<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\EmailSequence;
use App\Models\EmailStep;
use Database\Seeders\EmailSequenceSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmailController extends ApiController
{
    public function index(): JsonResponse
    {
        try {
            (new EmailSequenceSeeder)->ensureReviewShield();
            (new EmailSequenceSeeder)->run();
        } catch (\Throwable) {
            // List whatever sequences already exist.
        }

        $sequences = EmailSequence::query()
            ->withCount(['steps' => fn ($query) => $query->where('is_active', true)])
            ->get();

        return $this->ok($sequences);
    }

    public function show(EmailSequence $sequence): JsonResponse
    {
        $sequence->load(['steps' => fn ($query) => $query->where('is_active', true)->orderBy('position')]);

        return $this->ok($sequence);
    }

    public function update(Request $request, EmailStep $step): JsonResponse
    {
        $data = $request->validate([
            'delay_days' => ['required', 'integer', 'min:0', 'max:400'],
            'subject' => ['required', 'string', 'max:190'],
            'preview' => ['nullable', 'string', 'max:190'],
            'body' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if ($request->exists('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $step->update($data);

        return $this->ok($step->fresh());
    }
}
