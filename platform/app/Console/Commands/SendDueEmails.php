<?php

namespace App\Console\Commands;

use App\Mail\NurtureMail;
use App\Models\EmailSend;
use App\Models\Lead;
use App\Services\ReviewService;
use App\Support\ResidentialEmailSchema;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDueEmails extends Command
{
    protected $signature = 'email:send-due';

    protected $description = 'Send scheduled nurture and review emails that are due';

    public function handle(): int
    {
        ResidentialEmailSchema::ensure();

        $sends = EmailSend::query()
            ->with(['step.sequence', 'lead'])
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->limit(100)
            ->get();

        foreach ($sends as $send) {
            if (! $send->lead?->email || ! $send->step?->is_active) {
                $send->update(['status' => 'skipped']);
                continue;
            }

            $skip = $this->skipReason($send->lead, $send->step->sequence?->name);
            if ($skip) {
                $send->update(['status' => 'skipped', 'error' => $skip]);
                continue;
            }

            try {
                Mail::to($send->lead->email)->send(new NurtureMail($send->step, $send->lead));
                $send->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
            } catch (\Throwable $e) {
                $send->update(['status' => 'failed', 'error' => $e->getMessage()]);
            }
        }

        $reviews = 0;
        try {
            $reviews = app(ReviewService::class)->sendDue();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
        }

        $this->info('Processed '.$sends->count().' nurture sends and '.$reviews.' review notes.');

        return self::SUCCESS;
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
}
