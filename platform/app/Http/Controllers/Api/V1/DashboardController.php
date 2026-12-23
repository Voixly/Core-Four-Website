<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Conversation;
use App\Models\EmailSend;
use App\Models\Job;
use App\Models\JobAppointment;
use App\Models\JobDocumentRequest;
use App\Models\JobInvoice;
use App\Models\JobTask;
use App\Models\Lead;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Support\EmailClickStats;
use Illuminate\Http\JsonResponse;

class DashboardController extends ApiController
{
    public function __invoke(): JsonResponse
    {
        return $this->ok([
            'new_leads' => Lead::query()->exceptProspects()->where('status', 'new')->count(),
            'prospects' => Lead::query()->where('source', 'prospect')->count(),
            'open_chats' => Conversation::query()->where('status', 'open')->count(),
            'held_reviews' => Review::query()->where('status', 'held')->count(),
            'open_jobs' => Job::query()->where('status', 'open')->count(),
            'emergency_jobs' => Job::query()->where('status', 'open')->where('urgency', 'emergency')->count(),
            'waiting_docs' => JobDocumentRequest::query()
                ->whereNull('fulfilled_by')
                ->where('required', true)
                ->whereHas('job', fn ($q) => $q->where('status', 'open'))
                ->count(),
            'mail' => [
                'scheduled' => EmailSend::query()->where('status', 'scheduled')->count(),
                'due' => EmailSend::query()->where('status', 'scheduled')->where('scheduled_at', '<=', now())->where('scheduled_at', '>=', now()->subDays(7))->count(),
                'overdue' => EmailSend::query()->where('status', 'scheduled')->where('scheduled_at', '<', now()->subDays(7))->count(),
                'sent_today' => EmailSend::query()->where('status', 'sent')->whereDate('sent_at', today())->count(),
                'sent_total' => EmailSend::query()->where('status', 'sent')->count(),
                'failed' => EmailSend::query()->where('status', 'failed')->count(),
                'clicks' => EmailClickStats::forSends(EmailSend::query()),
                'last_run_at' => Setting::get('mail_send_last_run'),
            ],
            'recent_leads' => Lead::query()->exceptProspects()->latest()->limit(8)->get(),
            'upcoming_appointments' => JobAppointment::query()
                ->with(['job.lead', 'assignee'])
                ->where('status', 'scheduled')
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(6)
                ->get(),
            'open_tasks' => JobTask::query()
                ->with('job')
                ->where('is_done', false)
                ->whereHas('job', fn ($q) => $q->where('status', 'open'))
                ->orderByRaw('due_on is null')
                ->orderBy('due_on')
                ->limit(6)
                ->get(),
            'unpaid_invoices' => JobInvoice::query()
                ->with('job')
                ->whereIn('status', ['draft', 'sent'])
                ->orderByRaw('due_on is null')
                ->orderBy('due_on')
                ->limit(6)
                ->get(),
        ]);
    }

    public function staff(): JsonResponse
    {
        return $this->ok(User::staff()->get(['id', 'name', 'email', 'phone', 'role']));
    }
}
