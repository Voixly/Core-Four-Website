<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\JobAppointment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $start = $request->filled('week')
            ? Carbon::parse($request->query('week'), config('app.timezone'))->startOfWeek(Carbon::MONDAY)
            : now(config('app.timezone'))->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

        $appointments = JobAppointment::query()
            ->with(['job.lead', 'assignee'])
            ->where('status', '!=', 'canceled')
            ->whereBetween('starts_at', [$start, $end])
            ->orderBy('starts_at')
            ->get();

        return $this->ok([
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'appointments' => $appointments,
        ]);
    }
}
