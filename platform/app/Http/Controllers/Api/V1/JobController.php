<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Job;
use App\Models\JobAppointment;
use App\Models\JobChangeOrder;
use App\Models\JobCostLine;
use App\Models\JobDocument;
use App\Models\JobInvoice;
use App\Models\JobMaterial;
use App\Models\JobQuote;
use App\Models\JobTask;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Services\JobOpsService;
use App\Services\JobService;
use App\Support\GrokbotActor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobController extends ApiController
{
    public function __construct(private JobOpsService $ops) {}

    public function index(Request $request): JsonResponse
    {
        $jobs = Job::query()
            ->with(['lead', 'assignee', 'stage', 'pipeline'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('pipeline'), function ($q, $slug) {
                $q->whereHas('pipeline', fn ($pipeline) => $pipeline->where('slug', $slug));
            })
            ->when($request->query('q'), function ($q, $term) {
                $q->where(function ($inner) use ($term) {
                    $inner->where('number', 'like', '%'.$term.'%')
                        ->orWhere('city', 'like', '%'.$term.'%')
                        ->orWhere('address', 'like', '%'.$term.'%')
                        ->orWhereHas('lead', fn ($lead) => $lead->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->latest()
            ->paginate(min(100, max(1, (int) $request->query('per_page', 25))));

        return $this->ok($jobs);
    }

    public function pipelines(): JsonResponse
    {
        return $this->ok(Pipeline::query()->where('is_active', true)->with('stages')->orderBy('sort')->get());
    }

    public function store(Request $request, JobService $jobs): JsonResponse
    {
        $data = $request->validate([
            'pipeline_id' => ['required', 'exists:pipelines,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'type' => ['nullable', 'in:residential,commercial'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:80'],
            'zip' => ['nullable', 'string', 'max:16'],
            'payment_path' => ['required', 'in:'.implode(',', Job::PAYMENT_PATHS)],
            'urgency' => ['required', 'in:standard,emergency'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'customer_summary' => ['nullable', 'string', 'max:2000'],
            'roof_type' => ['nullable', 'in:'.implode(',', Job::ROOF_TYPES)],
            'squares' => ['nullable', 'numeric', 'min:0'],
        ]);

        return $this->ok($jobs->createStandalone($data, GrokbotActor::user()), 201);
    }

    public function show(Job $job): JsonResponse
    {
        $job->load([
            'lead', 'pipeline.stages', 'stage', 'assignee',
            'contacts.user', 'events.user', 'documentRequests.fulfillment',
            'documents.user', 'invites',
            'appointments.assignee', 'quotes.items', 'changeOrders',
            'invoices', 'materials', 'tasks.assignee', 'warranties', 'costLines',
        ]);

        return $this->ok($job);
    }

    public function update(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
            'scheduled_at' => ['nullable', 'date'],
            'customer_summary' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:open,on_hold,won,lost'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:80'],
            'zip' => ['nullable', 'string', 'max:16'],
            'payment_path' => ['nullable', 'in:'.implode(',', Job::PAYMENT_PATHS)],
            'urgency' => ['nullable', 'in:standard,emergency'],
            'roof_type' => ['nullable', 'in:'.implode(',', Job::ROOF_TYPES)],
            'squares' => ['nullable', 'numeric', 'min:0'],
            'stories' => ['nullable', 'integer', 'min:1', 'max:8'],
            'pitch' => ['nullable', 'string', 'max:24'],
            'material_system' => ['nullable', 'string', 'max:80'],
            'insurance_carrier' => ['nullable', 'string', 'max:120'],
            'claim_number' => ['nullable', 'string', 'max:80'],
            'hoa_name' => ['nullable', 'string', 'max:120'],
            'access_notes' => ['nullable', 'string', 'max:2000'],
            'crew_name' => ['nullable', 'string', 'max:120'],
        ]);

        $job->update($data);
        $job->log(GrokbotActor::user(), 'updated', 'Job details saved');

        return $this->ok($job->fresh(['lead', 'stage', 'assignee']));
    }

    public function move(Request $request, Job $job, JobService $jobs): JsonResponse
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:pipeline_stages,id'],
        ]);
        $stage = PipelineStage::query()->findOrFail($data['stage_id']);

        try {
            $jobs->move($job, $stage, GrokbotActor::user());
        } catch (\InvalidArgumentException $e) {
            return $this->fail($e->getMessage());
        }

        return $this->ok($job->fresh(['stage']));
    }

    public function note(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
            'customer_visible' => ['nullable', 'boolean'],
        ]);
        $this->ops->addNote($job, $data['body'], GrokbotActor::user(), $request->boolean('customer_visible'));

        return $this->ok($job->fresh(['events']), 201);
    }

    public function storeAppointment(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:'.implode(',', JobAppointment::TYPES)],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'title' => ['nullable', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        return $this->ok($this->ops->scheduleAppointment($job, $data, GrokbotActor::user()), 201);
    }

    public function updateAppointment(Request $request, Job $job, JobAppointment $appointment): JsonResponse
    {
        abort_unless($appointment->job_id === $job->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', JobAppointment::STATUSES)],
        ]);

        return $this->ok($this->ops->updateAppointment($appointment, $data, GrokbotActor::user()));
    }

    public function storeQuote(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.label' => ['required_with:items', 'string', 'max:160'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.unit' => ['nullable', 'string', 'max:24'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        return $this->ok($this->ops->createQuote($job, $data, $data['items'] ?? [], GrokbotActor::user()), 201);
    }

    public function addQuoteItem(Request $request, Job $job, JobQuote $quote): JsonResponse
    {
        abort_unless($quote->job_id === $job->id, 404);
        $data = $request->validate([
            'label' => ['required', 'string', 'max:160'],
            'qty' => ['required', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:24'],
            'unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        return $this->ok($this->ops->addQuoteItem($quote, $data, GrokbotActor::user()), 201);
    }

    public function quoteStatus(Request $request, Job $job, JobQuote $quote): JsonResponse
    {
        abort_unless($quote->job_id === $job->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', JobQuote::STATUSES)],
        ]);

        return $this->ok($this->ops->setQuoteStatus($quote, $data['status'], GrokbotActor::user()));
    }

    public function storeChangeOrder(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($this->ops->createChangeOrder($job, $data, GrokbotActor::user()), 201);
    }

    public function changeOrderStatus(Request $request, Job $job, JobChangeOrder $order): JsonResponse
    {
        abort_unless($order->job_id === $job->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', JobChangeOrder::STATUSES)],
        ]);

        return $this->ok($this->ops->setChangeOrderStatus($order, $data['status'], GrokbotActor::user()));
    }

    public function storeInvoice(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'kind' => ['required', 'in:'.implode(',', JobInvoice::KINDS)],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($this->ops->createInvoice($job, $data, GrokbotActor::user()), 201);
    }

    public function invoiceStatus(Request $request, Job $job, JobInvoice $invoice): JsonResponse
    {
        abort_unless($invoice->job_id === $job->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', JobInvoice::STATUSES)],
        ]);

        return $this->ok($this->ops->setInvoiceStatus($invoice, $data['status'], GrokbotActor::user()));
    }

    public function storeMaterial(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'qty' => ['required', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:24'],
            'status' => ['nullable', 'in:'.implode(',', JobMaterial::STATUSES)],
            'vendor' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($this->ops->addMaterial($job, $data, GrokbotActor::user()), 201);
    }

    public function materialStatus(Request $request, Job $job, JobMaterial $material): JsonResponse
    {
        abort_unless($material->job_id === $job->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', JobMaterial::STATUSES)],
        ]);

        return $this->ok($this->ops->setMaterialStatus($material, $data['status'], GrokbotActor::user()));
    }

    public function storeTask(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_on' => ['nullable', 'date'],
        ]);

        return $this->ok($this->ops->addTask($job, $data, GrokbotActor::user()), 201);
    }

    public function toggleTask(Job $job, JobTask $task): JsonResponse
    {
        abort_unless($task->job_id === $job->id, 404);

        return $this->ok($this->ops->toggleTask($task, GrokbotActor::user()));
    }

    public function storeWarranty(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'kind' => ['required', 'in:workmanship,manufacturer'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'registration' => ['nullable', 'string', 'max:80'],
            'starts_on' => ['nullable', 'date'],
            'expires_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($this->ops->addWarranty($job, $data, GrokbotActor::user()), 201);
    }

    public function storeCost(Request $request, Job $job): JsonResponse
    {
        $data = $request->validate([
            'kind' => ['required', 'in:'.implode(',', JobCostLine::KINDS)],
            'label' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        return $this->ok($this->ops->addCostLine($job, $data, GrokbotActor::user()), 201);
    }

    public function invite(Request $request, Job $job, JobService $jobs): JsonResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'contact_role' => ['nullable', 'in:homeowner,pm,other'],
        ]);

        return $this->ok($jobs->invite($job, $data, GrokbotActor::user()), 201);
    }

    public function requestDocument(Request $request, Job $job, JobService $jobs): JsonResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:40'],
            'required' => ['nullable', 'boolean'],
        ]);

        return $this->ok($jobs->addRequest($job, $data, GrokbotActor::user()), 201);
    }

    public function upload(Request $request, Job $job, JobService $jobs): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,jpg,jpeg,png,heic,webp'],
            'request_id' => ['nullable', 'exists:job_document_requests,id'],
            'category' => ['nullable', 'string', 'max:40'],
            'visibility' => ['nullable', 'in:staff,customer'],
        ]);

        return $this->ok($jobs->storeDocument($job, $request->file('file'), GrokbotActor::user(), $data), 201);
    }

    public function download(Job $job, JobDocument $document): StreamedResponse
    {
        abort_unless($document->job_id === $job->id, 404);

        return Storage::disk('documents')->download($document->path, $document->original_name);
    }
}
