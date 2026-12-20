<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\GrokbotKey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetaController extends ApiController
{
    public function health(): JsonResponse
    {
        $fromEnv = strtolower(trim((string) config('grokbot.key_hash'))) !== ''
            || trim((string) config('grokbot.key')) !== ''
            || trim((string) getenv('GROKBOT_API_KEY_HASH')) !== ''
            || trim((string) getenv('GROKBOT_API_KEY')) !== '';

        return response()->json([
            'ok' => true,
            'service' => 'core-four-grokbot',
            'configured' => GrokbotKey::configured(),
            'hash_from_env' => $fromEnv,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        return $this->ok([
            'name' => 'Core Four Roofing Grokbot API',
            'auth' => 'Authorization: Bearer <key> or X-Grokbot-Key: <key>',
            'base' => rtrim($request->getSchemeAndHttpHost(), '/').'/api/v1',
            'endpoints' => [
                'GET /api/v1' => 'This catalog',
                'GET /api/v1/dashboard' => 'Counts and recent work',
                'GET /api/v1/staff' => 'Active staff for assignment',
                'GET /api/v1/prospects' => 'List prospects',
                'POST /api/v1/prospects' => 'Add or update a prospect and enroll outreach',
                'GET /api/v1/prospects/{id}' => 'Show a prospect',
                'PATCH /api/v1/prospects/{id}' => 'Update a prospect',
                'POST /api/v1/prospects/{id}/promote' => 'Move a prospect into Leads and stop outreach',
                'DELETE /api/v1/prospects/{id}' => 'Delete a prospect. Send confirm_word=DELETE',
                'GET /api/v1/leads' => 'List website and promoted leads',
                'GET /api/v1/leads/{id}' => 'Show a lead',
                'PATCH /api/v1/leads/{id}' => 'Update status, owner, or notes',
                'POST /api/v1/leads/{id}/notes' => 'Add a lead note',
                'POST /api/v1/leads/{id}/jobs' => 'Open a job from a lead',
                'POST /api/v1/leads/{id}/jobnimbus' => 'Push one lead to JobNimbus',
                'DELETE /api/v1/leads/{id}' => 'Delete a lead. Send confirm_word=DELETE',
                'GET /api/v1/jobs' => 'List jobs',
                'POST /api/v1/jobs' => 'Create a job',
                'GET /api/v1/jobs/{id}' => 'Show a job and its ops records',
                'PATCH /api/v1/jobs/{id}' => 'Update job details',
                'POST /api/v1/jobs/{id}/move' => 'Move a job to another stage',
                'POST /api/v1/jobs/{id}/notes' => 'Add a job note',
                'POST /api/v1/jobs/{id}/appointments' => 'Book an appointment',
                'PATCH /api/v1/jobs/{id}/appointments/{appointment}' => 'Update appointment status',
                'POST /api/v1/jobs/{id}/quotes' => 'Create an estimate',
                'POST /api/v1/jobs/{id}/quotes/{quote}/items' => 'Add an estimate line',
                'POST /api/v1/jobs/{id}/quotes/{quote}/status' => 'Set estimate status',
                'POST /api/v1/jobs/{id}/change-orders' => 'Create a change order',
                'POST /api/v1/jobs/{id}/change-orders/{order}/status' => 'Set change order status',
                'POST /api/v1/jobs/{id}/invoices' => 'Create an invoice',
                'POST /api/v1/jobs/{id}/invoices/{invoice}/status' => 'Set invoice status',
                'POST /api/v1/jobs/{id}/materials' => 'Add a material',
                'POST /api/v1/jobs/{id}/materials/{material}/status' => 'Set material status',
                'POST /api/v1/jobs/{id}/tasks' => 'Add a task',
                'POST /api/v1/jobs/{id}/tasks/{task}/toggle' => 'Toggle a task',
                'POST /api/v1/jobs/{id}/warranties' => 'Record a warranty',
                'POST /api/v1/jobs/{id}/costs' => 'Log a cost',
                'POST /api/v1/jobs/{id}/invite' => 'Invite a customer to the job portal',
                'POST /api/v1/jobs/{id}/requests' => 'Request a document',
                'POST /api/v1/jobs/{id}/documents' => 'Upload a job file',
                'GET /api/v1/schedule' => 'Week schedule',
                'GET /api/v1/chat' => 'List chat and email threads',
                'GET /api/v1/chat/{id}' => 'Show a thread',
                'POST /api/v1/chat/{id}/reply' => 'Reply in chat or email',
                'POST /api/v1/chat/{id}/close' => 'Close a thread',
                'POST /api/v1/chat/{id}/convert' => 'Convert a chat to a lead',
                'GET /api/v1/reviews' => 'List Review Shield records',
                'POST /api/v1/reviews' => 'Create a review invite',
                'GET /api/v1/reviews/{id}' => 'Show a review',
                'PATCH /api/v1/reviews/{id}' => 'Update a review',
                'POST /api/v1/reviews/send-pending' => 'Send waiting review notes',
                'POST /api/v1/reviews/jobnimbus' => 'Pull completed JobNimbus reviews',
                'GET /api/v1/email/sequences' => 'List email flows',
                'GET /api/v1/email/sequences/{id}' => 'Show a flow and its emails',
                'PATCH /api/v1/email/steps/{id}' => 'Edit an email step',
                'GET /api/v1/guides' => 'List guides',
                'POST /api/v1/guides' => 'Add a guide',
                'POST /api/v1/guides/{id}/toggle' => 'Turn a guide on or off',
                'GET /api/v1/users' => 'List staff and customers',
                'POST /api/v1/users' => 'Add a staff user and send an invite',
                'PATCH /api/v1/users/{id}' => 'Update a user',
                'POST /api/v1/users/{id}/invite' => 'Resend a staff invite',
                'POST /api/v1/users/{id}/toggle' => 'Enable or disable a user',
                'DELETE /api/v1/users/{id}' => 'Delete a user. Send confirm_word=DELETE',
                'GET /api/v1/settings' => 'Read office settings',
                'PATCH /api/v1/settings' => 'Update office settings',
                'GET /api/v1/reports' => 'List reports',
                'GET /api/v1/reports/performance' => 'Performance report data',
                'GET /api/v1/ads' => 'Residential ads plan',
                'GET /api/v1/ads/chatgpt' => 'ChatGPT ads plan',
            ],
        ]);
    }
}
