<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Lead;
use App\Services\JobNimbusService;
use App\Services\JobService;
use App\Support\GrokbotActor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $leads = Lead::query()
            ->exceptProspects()
            ->with('assignee')
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->when($request->query('source'), fn ($q, $source) => $q->where('source', $source))
            ->when($request->query('q'), function ($q, $term) {
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('city', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(min(100, max(1, (int) $request->query('per_page', 25))));

        return $this->ok($leads);
    }

    public function show(Lead $lead): JsonResponse
    {
        abort_if($lead->source === 'prospect', 404);
        $lead->load(['events.user', 'assignee', 'job']);

        return $this->ok($lead);
    }

    public function update(Request $request, Lead $lead): JsonResponse
    {
        abort_if($lead->source === 'prospect', 404);
        $data = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', Lead::STATUSES)],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'zip' => ['nullable', 'string', 'max:16'],
        ]);

        $changes = [];
        foreach ($data as $key => $value) {
            if ((string) $lead->{$key} !== (string) $value) {
                $changes[] = $key.' → '.($value ?: 'none');
            }
        }
        $lead->update($data);
        if ($changes) {
            $lead->log(GrokbotActor::user(), 'updated', implode(', ', $changes));
        }

        return $this->ok($lead->fresh(['assignee', 'job']));
    }

    public function note(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);
        $event = $lead->log(GrokbotActor::user(), 'note', $data['body']);

        return $this->ok($event, 201);
    }

    public function createJob(Request $request, Lead $lead, JobService $jobs): JsonResponse
    {
        abort_if($lead->source === 'prospect', 404);
        $data = $request->validate([
            'pipeline_id' => ['required', 'exists:pipelines,id'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:80'],
            'zip' => ['nullable', 'string', 'max:16'],
            'payment_path' => ['required', 'in:insurance,retail,financing,commercial_capex'],
            'urgency' => ['required', 'in:standard,emergency'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'customer_summary' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($jobs->createFromLead($lead, $data, GrokbotActor::user()), 201);
    }

    public function jobNimbus(Lead $lead, JobNimbusService $jobNimbus): JsonResponse
    {
        $sent = $jobNimbus->pushLead($lead);
        if ($sent === true) {
            return $this->ok(['synced' => true]);
        }
        if ($sent === null) {
            return $this->fail('JobNimbus is not connected.', 503);
        }

        return $this->fail('JobNimbus did not take this lead.', 502);
    }

    public function destroy(Request $request, Lead $lead): JsonResponse
    {
        $request->validate([
            'confirm_word' => ['required', 'in:DELETE'],
        ]);
        $name = $lead->name;
        $lead->delete();

        return $this->ok(['deleted' => $name]);
    }
}
