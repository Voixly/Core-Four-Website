<?php

use App\Http\Controllers\Api\V1\ChatController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EmailController;
use App\Http\Controllers\Api\V1\GuideController;
use App\Http\Controllers\Api\V1\JobController;
use App\Http\Controllers\Api\V1\LeadController;
use App\Http\Controllers\Api\V1\MetaController;
use App\Http\Controllers\Api\V1\ProspectController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\ScheduleController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/v1/health', [MetaController::class, 'health']);

Route::prefix('v1')->middleware(['grokbot', 'throttle:120,1'])->group(function () {
    Route::get('/', [MetaController::class, 'index']);
    Route::get('/dashboard', DashboardController::class);
    Route::get('/staff', [DashboardController::class, 'staff']);

    Route::get('/prospects', [ProspectController::class, 'index']);
    Route::post('/prospects', [ProspectController::class, 'store']);
    Route::get('/prospects/{lead}', [ProspectController::class, 'show']);
    Route::patch('/prospects/{lead}', [ProspectController::class, 'update']);
    Route::post('/prospects/{lead}/promote', [ProspectController::class, 'promote']);
    Route::delete('/prospects/{lead}', [ProspectController::class, 'destroy']);

    Route::get('/leads', [LeadController::class, 'index']);
    Route::get('/leads/{lead}', [LeadController::class, 'show']);
    Route::patch('/leads/{lead}', [LeadController::class, 'update']);
    Route::post('/leads/{lead}/notes', [LeadController::class, 'note']);
    Route::post('/leads/{lead}/jobs', [LeadController::class, 'createJob']);
    Route::post('/leads/{lead}/jobnimbus', [LeadController::class, 'jobNimbus']);
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy']);

    Route::get('/pipelines', [JobController::class, 'pipelines']);
    Route::get('/jobs', [JobController::class, 'index']);
    Route::post('/jobs', [JobController::class, 'store']);
    Route::get('/jobs/{job}', [JobController::class, 'show']);
    Route::patch('/jobs/{job}', [JobController::class, 'update']);
    Route::post('/jobs/{job}/move', [JobController::class, 'move']);
    Route::post('/jobs/{job}/notes', [JobController::class, 'note']);
    Route::post('/jobs/{job}/appointments', [JobController::class, 'storeAppointment']);
    Route::patch('/jobs/{job}/appointments/{appointment}', [JobController::class, 'updateAppointment']);
    Route::post('/jobs/{job}/quotes', [JobController::class, 'storeQuote']);
    Route::post('/jobs/{job}/quotes/{quote}/items', [JobController::class, 'addQuoteItem']);
    Route::post('/jobs/{job}/quotes/{quote}/status', [JobController::class, 'quoteStatus']);
    Route::post('/jobs/{job}/change-orders', [JobController::class, 'storeChangeOrder']);
    Route::post('/jobs/{job}/change-orders/{order}/status', [JobController::class, 'changeOrderStatus']);
    Route::post('/jobs/{job}/invoices', [JobController::class, 'storeInvoice']);
    Route::post('/jobs/{job}/invoices/{invoice}/status', [JobController::class, 'invoiceStatus']);
    Route::post('/jobs/{job}/materials', [JobController::class, 'storeMaterial']);
    Route::post('/jobs/{job}/materials/{material}/status', [JobController::class, 'materialStatus']);
    Route::post('/jobs/{job}/tasks', [JobController::class, 'storeTask']);
    Route::post('/jobs/{job}/tasks/{task}/toggle', [JobController::class, 'toggleTask']);
    Route::post('/jobs/{job}/warranties', [JobController::class, 'storeWarranty']);
    Route::post('/jobs/{job}/costs', [JobController::class, 'storeCost']);
    Route::post('/jobs/{job}/invite', [JobController::class, 'invite']);
    Route::post('/jobs/{job}/requests', [JobController::class, 'requestDocument']);
    Route::post('/jobs/{job}/documents', [JobController::class, 'upload']);
    Route::get('/jobs/{job}/documents/{document}', [JobController::class, 'download']);

    Route::get('/schedule', ScheduleController::class);

    Route::get('/chat', [ChatController::class, 'index']);
    Route::get('/chat/{conversation}', [ChatController::class, 'show']);
    Route::post('/chat/{conversation}/reply', [ChatController::class, 'reply']);
    Route::post('/chat/{conversation}/close', [ChatController::class, 'close']);
    Route::post('/chat/{conversation}/convert', [ChatController::class, 'convert']);

    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::post('/reviews/send-pending', [ReviewController::class, 'sendPending']);
    Route::post('/reviews/jobnimbus', [ReviewController::class, 'jobNimbus']);
    Route::get('/reviews/{review}', [ReviewController::class, 'show']);
    Route::patch('/reviews/{review}', [ReviewController::class, 'update']);

    Route::get('/email/sequences', [EmailController::class, 'index']);
    Route::get('/email/sequences/{sequence}', [EmailController::class, 'show']);
    Route::patch('/email/steps/{step}', [EmailController::class, 'update']);

    Route::get('/guides', [GuideController::class, 'index']);
    Route::post('/guides', [GuideController::class, 'store']);
    Route::post('/guides/{guide}/toggle', [GuideController::class, 'toggle']);

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::patch('/users/{user}', [UserController::class, 'update']);
    Route::post('/users/{user}/invite', [UserController::class, 'invite']);
    Route::post('/users/{user}/toggle', [UserController::class, 'toggle']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);

    Route::get('/settings', [SettingController::class, 'show']);
    Route::patch('/settings', [SettingController::class, 'update']);

    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/performance', [ReportController::class, 'performance']);
    Route::get('/ads', [ReportController::class, 'ads']);
    Route::get('/ads/chatgpt', [ReportController::class, 'chatgptAds']);
});
