<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Guide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuideController extends ApiController
{
    public function index(): JsonResponse
    {
        return $this->ok(Guide::query()->withCount('downloads')->orderBy('title')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'excerpt' => ['nullable', 'string'],
            'audience' => ['required', 'in:residential,commercial'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $filename = null;
        if ($request->hasFile('file')) {
            $filename = $request->file('file')->store('', 'guides');
        }

        $guide = Guide::query()->create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'excerpt' => $data['excerpt'] ?? null,
            'audience' => $data['audience'],
            'filename' => $filename,
            'is_active' => true,
        ]);

        return $this->ok($guide, 201);
    }

    public function toggle(Guide $guide): JsonResponse
    {
        $guide->update(['is_active' => ! $guide->is_active]);

        return $this->ok($guide);
    }
}
