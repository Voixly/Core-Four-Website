<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Lead;
use App\Services\LeadService;
use App\Support\GrokbotActor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProspectController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $prospects = Lead::query()
            ->with('assignee')
            ->where('source', 'prospect')
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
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

        return $this->ok($prospects);
    }

    public function store(Request $request, LeadService $leads): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'type' => ['required', 'in:residential,commercial,coatings'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead = $leads->captureProspect($data + [
            'page_url' => 'grokbot',
        ]);

        return $this->ok($lead->fresh(), 201);
    }

    public function show(Lead $lead): JsonResponse
    {
        abort_unless($lead->source === 'prospect', 404);
        $lead->load(['events', 'assignee']);

        return $this->ok($lead);
    }

    public function update(Request $request, Lead $lead, LeadService $leads): JsonResponse
    {
        abort_unless($lead->source === 'prospect', 404);

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'type' => ['nullable', 'in:residential,commercial,coatings'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $updated = $leads->captureProspect([
            'name' => $data['name'] ?? $lead->name,
            'email' => $data['email'] ?? $lead->email,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $lead->phone,
            'city' => $data['city'] ?? $lead->city,
            'type' => $data['type'] ?? $lead->type,
            'notes' => array_key_exists('notes', $data) ? $data['notes'] : $lead->notes,
            'page_url' => 'grokbot',
        ]);

        return $this->ok($updated->fresh());
    }

    public function promote(Lead $lead, LeadService $leads): JsonResponse
    {
        abort_unless($lead->source === 'prospect', 404);

        return $this->ok($leads->promote($lead, GrokbotActor::user(), 'Grokbot marked this prospect as responded.'));
    }

    public function destroy(Request $request, Lead $lead): JsonResponse
    {
        abort_unless($lead->source === 'prospect', 404);
        $request->validate(['confirm_word' => ['required', 'in:DELETE']]);
        $name = $lead->name;
        $lead->delete();

        return $this->ok(['deleted' => $name]);
    }
}
