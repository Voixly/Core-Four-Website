<?php

namespace App\Services;

use App\Mail\NurtureMail;
use App\Models\EmailSend;
use App\Models\EmailStep;
use App\Models\Lead;
use App\Models\Setting;
use App\Support\EmailClickSchema;
use App\Support\EmailClickStats;
use App\Support\MailRuntime;
use App\Support\ResendRateLimiter;
use App\Support\ResidentialEmailSchema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class NurtureSender
{
    public const OVERDUE_DAYS = 7;

    /**
     * @return array{processed:int,sent:int,skipped:int,failed:int,held:int,reviews:int,busy:bool}
     */
    public function run(int $limit = 100, bool $includeOverdue = false, ?int $leadId = null, bool $includeReviews = true): array
    {
        $empty = [
            'processed' => 0,
            'sent' => 0,
            'skipped' => 0,
            'failed' => 0,
            'held' => 0,
            'reviews' => 0,
            'busy' => false,
        ];

        if (! Schema::hasTable('email_sends')) {
            return $empty;
        }

        $lock = Cache::lock('nurture-send-due', 180);
        if (! $lock->get()) {
            $empty['busy'] = true;

            return $empty;
        }

        try {
            MailRuntime::apply();
            ResidentialEmailSchema::ensure();
            $this->requeueRateLimited();

            $query = EmailSend::query()
                ->with(['step.sequence', 'lead'])
                ->where('status', 'scheduled')
                ->where('scheduled_at', '<=', now())
                ->orderBy('scheduled_at')
                ->orderBy('id');

            if ($leadId) {
                $query->where('lead_id', $leadId);
            } elseif (! $includeOverdue) {
                $query->where('scheduled_at', '>=', now()->subDays(self::OVERDUE_DAYS));
            }

            $query->whereNotExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('email_sends as earlier_sends')
                    ->join('email_steps as earlier_steps', 'earlier_steps.id', '=', 'earlier_sends.email_step_id')
                    ->join('email_steps as current_steps', 'current_steps.id', '=', 'email_sends.email_step_id')
                    ->whereColumn('earlier_sends.lead_id', 'email_sends.lead_id')
                    ->where('earlier_sends.status', 'scheduled')
                    ->whereColumn('earlier_steps.email_sequence_id', 'current_steps.email_sequence_id')
                    ->whereColumn('earlier_steps.delay_days', '<', 'current_steps.delay_days');
            });

            $sends = $query->limit(max(1, $limit))->get();
            $result = $empty;
            $result['held'] = $this->overdueCount();

            foreach ($sends as $send) {
                $result['processed']++;
                $outcome = $this->deliver($send);
                if (isset($result[$outcome]) && $outcome !== 'held') {
                    $result[$outcome]++;
                }
            }

            if ($includeReviews && $leadId === null) {
                try {
                    $result['reviews'] = app(ReviewService::class)->sendDue();
                } catch (\Throwable $e) {
                    Setting::put('mail_send_last_error', mb_substr($e->getMessage(), 0, 500));
                }
            }

            $this->recordRun($result);

            return $result;
        } finally {
            $lock->release();
        }
    }

    /**
     * @return array{processed:int,sent:int,skipped:int,failed:int,held:int,reviews:int,busy:bool}
     */
    public function sendDueForLead(int $leadId): array
    {
        return $this->run(10, true, $leadId, false);
    }

    public function catchUpIfStale(): void
    {
        $last = Setting::get('mail_send_last_run');
        if (is_string($last) && $last !== '') {
            try {
                if (\Illuminate\Support\Carbon::parse($last)->gt(now()->subMinutes(5))) {
                    return;
                }
            } catch (\Throwable) {
                // A bad timestamp should not block the next send.
            }
        }

        $this->run(25, false);
    }

    public function retryFailed(int $limit = 100): int
    {
        $ids = EmailSend::query()
            ->where('status', 'failed')
            ->orderBy('id')
            ->limit(max(1, $limit))
            ->pluck('id');

        if ($ids->isEmpty()) {
            return 0;
        }

        EmailSend::query()->whereIn('id', $ids)->update([
            'status' => 'scheduled',
            'error' => null,
            'scheduled_at' => now(),
        ]);

        return $ids->count();
    }

    /**
     * @return array<string, mixed>
     */
    public function snapshot(): array
    {
        MailRuntime::apply();
        EmailClickSchema::ensure();

        $now = now();
        $fresh = $now->copy()->subDays(self::OVERDUE_DAYS);
        $lastResult = Setting::get('mail_send_last_result');
        $decoded = is_string($lastResult) ? json_decode($lastResult, true) : null;

        $recent = EmailSend::query()
            ->with(['lead', 'step.sequence'])
            ->whereHas('lead', fn ($query) => $query->where('source', 'prospect'))
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        return [
            'mailer' => (string) config('mail.default'),
            'from' => (string) config('mail.from.address'),
            'resend_key_set' => MailRuntime::resendKey() !== '',
            'ready' => MailRuntime::ready(),
            'scheduled' => EmailSend::query()->where('status', 'scheduled')->count(),
            'due' => EmailSend::query()
                ->where('status', 'scheduled')
                ->where('scheduled_at', '<=', $now)
                ->where('scheduled_at', '>=', $fresh)
                ->count(),
            'overdue' => $this->overdueCount(),
            'later' => EmailSend::query()
                ->where('status', 'scheduled')
                ->where('scheduled_at', '>', $now)
                ->count(),
            'sent_today' => EmailSend::query()->where('status', 'sent')->whereDate('sent_at', today())->count(),
            'sent_total' => EmailSend::query()->where('status', 'sent')->count(),
            'failed' => EmailSend::query()->where('status', 'failed')->count(),
            'skipped' => EmailSend::query()->where('status', 'skipped')->count(),
            'clicks' => EmailClickStats::forSends(EmailSend::query()),
            'last_run_at' => Setting::get('mail_send_last_run'),
            'last_result' => is_array($decoded) ? $decoded : [],
            'last_error' => Setting::get('mail_send_last_error'),
            'recent' => $recent,
        ];
    }

    public function queueLeadSend(Lead $lead): void
    {
        $leadId = $lead->id;
        if (! $leadId) {
            return;
        }

        if (app()->runningInConsole()) {
            return;
        }

        app()->terminating(function () use ($leadId) {
            try {
                app(self::class)->sendDueForLead($leadId);
            } catch (\Throwable) {
                // The five-minute sender can pick the email up if this request cannot send it.
            }
        });
    }

    private function deliver(EmailSend $send): string
    {
        if (! $send->lead?->email || ! $send->step?->is_active) {
            $send->update(['status' => 'skipped']);

            return 'skipped';
        }

        if ($this->earlierStepWaiting($send)) {
            return 'held';
        }

        $skip = $this->skipReason($send->lead, $send->step->sequence?->name);
        if ($skip) {
            $send->update(['status' => 'skipped', 'error' => $skip]);

            return 'skipped';
        }

        try {
            ResendRateLimiter::attempt(function () use ($send) {
                Mail::to($send->lead->email)->send(new NurtureMail($send->step, $send->lead, $send));
            });
            $send->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);

            return 'sent';
        } catch (\Throwable $e) {
            $message = mb_substr($e->getMessage(), 0, 500);
            Setting::put('mail_send_last_error', $message);

            if (ResendRateLimiter::isRateLimited($e)) {
                $send->update(['status' => 'scheduled', 'error' => $message]);

                return 'held';
            }

            $send->update(['status' => 'failed', 'error' => $message]);

            return 'failed';
        }
    }

    private function requeueRateLimited(): void
    {
        EmailSend::query()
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
    }

    private function earlierStepWaiting(EmailSend $send): bool
    {
        $step = $send->step;
        if (! $step instanceof EmailStep) {
            return false;
        }

        return EmailSend::query()
            ->where('lead_id', $send->lead_id)
            ->where('status', 'scheduled')
            ->where('id', '!=', $send->id)
            ->whereHas('step', function ($query) use ($step) {
                $query->where('email_sequence_id', $step->email_sequence_id)
                    ->where('delay_days', '<', $step->delay_days);
            })
            ->exists();
    }

    private function skipReason(Lead $lead, ?string $sequenceName): ?string
    {
        $email = strtolower(trim((string) $lead->email));
        if ($email !== '' && Lead::query()->whereRaw('lower(email) = ?', [$email])->whereNotNull('email_unsubscribed_at')->exists()) {
            return 'Unsubscribed';
        }

        if (! in_array($sequenceName, [NurtureMail::RESIDENTIAL_SEQUENCE, NurtureMail::RESIDENTIAL_OUTREACH], true)) {
            return null;
        }

        if ($lead->job_id || in_array($lead->status, ['inspected', 'bid', 'won', 'active'], true)) {
            return 'Inspection already booked.';
        }

        $requested = Lead::query()
            ->whereRaw('lower(email) = ?', [$email])
            ->whereIn('source', ['website', 'chat', 'responded'])
            ->whereNotIn('type', ['commercial', 'coatings'])
            ->exists();

        return $requested ? 'They asked for an inspection.' : null;
    }

    private function overdueCount(): int
    {
        return EmailSend::query()
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<', now()->subDays(self::OVERDUE_DAYS))
            ->count();
    }

    /**
     * @param  array{processed:int,sent:int,skipped:int,failed:int,held:int,reviews:int,busy:bool}  $result
     */
    private function recordRun(array $result): void
    {
        Setting::put('mail_send_last_run', now()->toIso8601String());
        Setting::put('mail_send_last_result', json_encode($result));
        if (($result['failed'] ?? 0) === 0) {
            Setting::put('mail_send_last_error', '');
        }
    }
}
