<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Lead;
use App\Models\Review;
use App\Services\JobNimbusService;
use App\Services\ReviewService;
use App\Support\GrokbotActor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $reviews = Review::query()
            ->with(['assignee', 'lead'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), function ($q, $term) {
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', '%'.$term.'%')
                        ->orWhere('city', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%')
                        ->orWhere('job', 'like', '%'.$term.'%');
                });
            })
            ->latest()
            ->paginate(min(100, max(1, (int) $request->query('per_page', 25))));

        return $this->ok($reviews);
    }

    public function store(Request $request, ReviewService $reviews): JsonResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'type' => ['nullable', 'in:residential,commercial'],
            'job' => ['nullable', 'string', 'max:120'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'job_id' => ['nullable', 'exists:roofing_jobs,id'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['lead_id'])) {
            $review = $reviews->inviteFromLead(
                Lead::query()->findOrFail($data['lead_id']),
                $request->boolean('send_email')
            );
            if (! empty($data['job_id']) && ! $review->job_id) {
                $review->update(['job_id' => $data['job_id']]);
            }
        } else {
            $review = $reviews->invite($data, GrokbotActor::user(), $request->boolean('send_email'));
        }

        return $this->ok($review->fresh(), 201);
    }

    public function show(Review $review): JsonResponse
    {
        $review->load(['lead', 'assignee', 'mailLogs']);

        return $this->ok($review);
    }

    public function update(Request $request, Review $review): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Review::STATUSES)],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'recovery_notes' => ['nullable', 'string', 'max:4000'],
        ]);
        $review->update($data);

        return $this->ok($review->fresh());
    }

    public function sendPending(ReviewService $reviews): JsonResponse
    {
        return $this->ok($reviews->sendPending());
    }

    public function jobNimbus(JobNimbusService $jobNimbus): JsonResponse
    {
        $result = $jobNimbus->pullCompletedReviews();

        return $result['ok'] ? $this->ok($result) : $this->fail($result['message'], 502);
    }
}
