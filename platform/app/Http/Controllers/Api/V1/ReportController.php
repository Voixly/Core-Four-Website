<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Report;
use App\Support\AdsPlan;
use App\Support\ChatGptAdsPlan;
use App\Support\PerformanceReport;
use Database\Seeders\ReportSeeder;
use Illuminate\Http\JsonResponse;

class ReportController extends ApiController
{
    public function index(): JsonResponse
    {
        try {
            (new ReportSeeder)->run();
        } catch (\Throwable) {
            // List whatever reports already exist.
        }

        return $this->ok(Report::query()->orderBy('title')->get());
    }

    public function performance(): JsonResponse
    {
        return $this->ok(PerformanceReport::make());
    }

    public function ads(): JsonResponse
    {
        return $this->ok(AdsPlan::make());
    }

    public function chatgptAds(): JsonResponse
    {
        return $this->ok(ChatGptAdsPlan::make());
    }
}
