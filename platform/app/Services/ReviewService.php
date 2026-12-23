<?php

namespace App\Services;

use App\Mail\ReviewInviteMail;
use App\Mail\ReviewRecoveryMail;
use App\Models\EmailSequence;
use App\Models\EmailStep;
use App\Models\Lead;
use App\Models\Review;
use App\Models\ReviewMailLog;
use App\Models\Setting;
use App\Models\User;
use App\Support\ResendRateLimiter;
use App\Support\ReviewMailSchema;
use Database\Seeders\EmailSequenceSeeder;
use Illuminate\Support\Facades\Mail;

class ReviewService
{
    public function invite(array $data, ?User $actor = null, bool $emailCustomer = false): Review
    {
        $review = Review::query()->create([
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'city' => $data['city'] ?? null,
            'type' => $data['type'] ?? 'residential',
            'job' => $data['job'] ?? null,
            'status' => 'pending',
            'source' => $data['source'] ?? 'invite',
            'lead_id' => $data['lead_id'] ?? null,
            'job_id' => $data['job_id'] ?? null,
        ]);

        if ($emailCustomer) {
            $this->emailCustomer($review);
        }

        return $review;
    }

    public function inviteFromLead(Lead $lead, bool $emailCustomer = false): Review
    {
        $existing = Review::query()->where('lead_id', $lead->id)->whereNull('stars')->latest()->first();
        if ($existing) {
            if ($emailCustomer) {
                $this->emailCustomer($existing);
            }

            return $existing;
        }

        return $this->invite([
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'city' => $lead->city,
            'type' => $lead->type,
            'job' => $lead->need,
            'source' => 'lead',
            'lead_id' => $lead->id,
            'job_id' => $lead->job_id,
        ], null, $emailCustomer);
    }

    public function rate(Review $review, array $data): Review
    {
        $stars = (int) $data['stars'];

        $review->fill([
            'name' => $data['name'] ?? $review->name,
            'email' => $data['email'] ?? $review->email,
            'phone' => $data['phone'] ?? $review->phone,
            'city' => $data['city'] ?? $review->city,
            'type' => $data['type'] ?? $review->type,
            'stars' => $stars,
            'comment' => $data['comment'] ?? $review->comment,
            'status' => $stars >= 4 ? 'invited' : 'held',
            'rated_at' => now(),
        ])->save();

        ReviewMailSchema::ensure();
        ReviewMailLog::query()
            ->where('review_id', $review->id)
            ->where('status', 'scheduled')
            ->update(['status' => 'skipped']);

        if ($stars <= 3) {
            $this->notifyOffice($review);
        }

        return $review->fresh();
    }

    /**
     * Email every unrated invite that has an address and has not already been sent the series.
     *
     * @return array{sent: int, failed: int, missing_email: int}
     */
    public function sendPending(): array
    {
        ReviewMailSchema::ensure();

        $missingEmail = Review::query()
            ->where('status', 'pending')
            ->whereNull('stars')
            ->where(function ($query) {
                $query->whereNull('email')->orWhere('email', '');
            })
            ->count();

        $reviews = Review::query()
            ->where('status', 'pending')
            ->whereNull('stars')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereDoesntHave('mailLogs', function ($query) {
                $query->whereIn('status', ['sent', 'scheduled', 'sending']);
            })
            ->orderBy('id')
            ->limit(200)
            ->get();

        $sent = 0;
        $failed = 0;
        $queued = 0;

        foreach ($reviews as $review) {
            $result = $this->emailCustomer($review);
            if ($result === 'sent') {
                $sent++;
            } elseif ($result === 'failed') {
                $failed++;
            } elseif ($result === 'scheduled') {
                $queued++;
            }
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'queued' => $queued,
            'missing_email' => $missingEmail,
        ];
    }

    /**
     * Send the first Review Shield note now and line up the rest.
     * sent, failed, skipped when there is no address, or rated when they already answered.
     */
    public function emailCustomer(Review $review): string
    {
        if ($review->stars) {
            $review->emailResult = 'rated';

            return 'rated';
        }

        if (! $review->email) {
            $review->emailResult = 'skipped';

            return 'skipped';
        }

        ReviewMailSchema::ensure();
        $steps = $this->reviewSteps();
        $first = $steps->first();
        $log = ReviewMailLog::query()->create([
            'review_id' => $review->id,
            'email_step_id' => $first?->id,
            'email' => $review->email,
            'subject' => $first?->subject,
            'status' => 'sending',
            'scheduled_at' => now(),
        ]);
        $mail = new ReviewInviteMail($review, $first, $log);

        try {
            ResendRateLimiter::attempt(fn () => Mail::to($review->email)->send($mail));
            $log->update([
                'subject' => $mail->subjectLine(),
                'status' => 'sent',
                'error' => null,
                'sent_at' => now(),
            ]);
            $this->scheduleFollowUps($review, $steps->slice(1));
            $review->emailResult = 'sent';

            return 'sent';
        } catch (\Throwable $e) {
            $rateLimited = ResendRateLimiter::isRateLimited($e);
            $log->update([
                'subject' => $mail->subjectLine(),
                'status' => $rateLimited ? 'scheduled' : 'failed',
                'error' => mb_substr($e->getMessage(), 0, 500),
                'scheduled_at' => $rateLimited ? now() : $log->scheduled_at,
                'sent_at' => $rateLimited ? null : now(),
            ]);
            $review->emailResult = $rateLimited ? 'scheduled' : 'failed';

            return $review->emailResult;
        }
    }

    /**
     * Send follow-up notes that are due. Stops if they already rated.
     */
    public function sendDue(): int
    {
        ReviewMailSchema::ensure();
        ReviewMailLog::query()
            ->where('status', 'failed')
            ->where(function ($query) {
                $query->where('error', 'like', '%Too many requests%')
                    ->orWhere('error', 'like', '%10 requests per second%')
                    ->orWhere('error', 'like', '%rate limit%');
            })
            ->update([
                'status' => 'scheduled',
                'error' => null,
                'scheduled_at' => now(),
            ]);
        $due = ReviewMailLog::query()
            ->with('review')
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->limit(100)
            ->get();

        foreach ($due as $log) {
            $review = $log->review;
            $step = $log->email_step_id ? EmailStep::query()->find($log->email_step_id) : null;

            if (! $review || $review->stars || ! $review->email || ($step && ! $step->is_active)) {
                $log->update(['status' => 'skipped']);
                continue;
            }

            $mail = new ReviewInviteMail($review, $step, $log);

            try {
                ResendRateLimiter::attempt(fn () => Mail::to($review->email)->send($mail));
                $log->update([
                    'email' => $review->email,
                    'subject' => $mail->subjectLine(),
                    'status' => 'sent',
                    'error' => null,
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                $rateLimited = ResendRateLimiter::isRateLimited($e);
                $log->update([
                    'status' => $rateLimited ? 'scheduled' : 'failed',
                    'error' => mb_substr($e->getMessage(), 0, 500),
                    'scheduled_at' => $rateLimited ? now()->addSeconds(2) : $log->scheduled_at,
                    'sent_at' => $rateLimited ? null : now(),
                ]);
            }
        }

        return $due->count();
    }

    private function scheduleFollowUps(Review $review, $steps): void
    {
        foreach ($steps as $step) {
            $already = ReviewMailLog::query()
                ->where('review_id', $review->id)
                ->where('email_step_id', $step->id)
                ->whereIn('status', ['scheduled', 'sent'])
                ->exists();

            if ($already) {
                continue;
            }

            $mail = new ReviewInviteMail($review, $step);
            ReviewMailLog::query()->create([
                'review_id' => $review->id,
                'email_step_id' => $step->id,
                'email' => $review->email,
                'subject' => $mail->subjectLine(),
                'status' => 'scheduled',
                'scheduled_at' => now()->addDays((int) $step->delay_days),
            ]);
        }
    }

    private function reviewSteps()
    {
        $sequence = EmailSequence::query()->where('name', 'Review Shield')->first();
        if (! $sequence) {
            try {
                (new EmailSequenceSeeder)->run();
            } catch (\Throwable) {
                return collect();
            }
            $sequence = EmailSequence::query()->where('name', 'Review Shield')->first();
        }

        return $sequence
            ? $sequence->steps()->where('is_active', true)->orderBy('position')->get()
            : collect();
    }

    public function googleUrl(): string
    {
        return (string) Setting::get(
            'google_review_url',
            'https://www.google.com/search?q=Core+Four+Roofing+Tomball+TX+reviews'
        );
    }

    public function yelpUrl(): string
    {
        return (string) Setting::get(
            'yelp_review_url',
            'https://www.yelp.com/biz/core-four-roofing-tomball-3'
        );
    }

    protected function notifyOffice(Review $review): void
    {
        $raw = Setting::get('notify_emails', config('mail.from.address'));
        $emails = array_values(array_filter(array_map('trim', explode(',', (string) $raw))));

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new ReviewRecoveryMail($review));
            } catch (\Throwable) {
                // Mail may not be configured locally.
            }
        }
    }
}
