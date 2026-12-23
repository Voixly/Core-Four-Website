@extends('layouts.admin')
@section('title', 'Dashboard')
@section('meta', 'Today at the Tomball office')
@section('content')
@php
    $tabs = [
        'today' => ['label' => 'Today', 'href' => route('admin.dashboard', ['section' => 'today'])],
        'jobs' => ['label' => 'Jobs', 'href' => route('admin.dashboard', ['section' => 'jobs'])],
        'leads' => ['label' => 'Leads', 'href' => route('admin.dashboard', ['section' => 'leads'])],
    ];
@endphp
<div class="cards">
    <a class="stat stat-link" href="{{ route('admin.leads.index', ['status' => 'new']) }}"><span>New leads</span><b>{{ $newLeads }}</b></a>
    <a class="stat stat-link" href="{{ route('admin.chat.index') }}"><span>Open chats</span><b>{{ $openChats }}</b></a>
    <div class="stat"><span>Inspections today</span><b>{{ $inspections }}</b></div>
    @if(auth()->user()->canManageSettings())
        <a class="stat stat-link" href="{{ route('admin.settings.edit', ['section' => 'mail']) }}">
            <span>Mail today</span>
            <b>{{ $mailHealth['sent'] }}</b>
            <small>{{ $mailHealth['scheduled'] }} queued · {{ $mailHealth['failed'] }} failed · {{ $mailHealth['clicks']['rate_label'] ?? '—' }} click rate</small>
        </a>
    @else
        <div class="stat">
            <span>Mail today</span>
            <b>{{ $mailHealth['sent'] }}</b>
            <small>{{ $mailHealth['scheduled'] }} queued · {{ $mailHealth['failed'] }} failed · {{ $mailHealth['clicks']['rate_label'] ?? '—' }} click rate</small>
        </div>
    @endif
    <a class="stat stat-link" href="{{ route('admin.reviews.index', ['status' => 'held']) }}"><span>Review Shield holds</span><b>{{ $heldReviews }}</b></a>
    <a class="stat stat-link" href="{{ route('admin.jobs.index') }}"><span>Open jobs</span><b>{{ $openJobs }}</b></a>
    <div class="stat"><span>Waiting on docs</span><b>{{ $waitingDocs }}</b></div>
    <div class="stat"><span>Emergency jobs</span><b>{{ $emergencyJobs }}</b></div>
</div>
@include('admin.partials.page-tabs', ['label' => 'Dashboard sections', 'tabs' => $tabs, 'current' => $section])

@if($section === 'today')
<div class="grid job-split">
    <div class="panel">
        <div class="panel-head">
            <h3>Upcoming visits</h3>
            <a href="{{ route('admin.schedule') }}">Open week</a>
        </div>
        @forelse($upcomingAppointments as $appointment)
            <a class="dash-row" href="{{ route('admin.jobs.show', ['job' => $appointment->job, 'tab' => 'schedule']) }}">
                <strong>{{ $appointment->job->number }}</strong>
                <span>{{ $appointment->label() }}</span>
                <small>{{ $appointment->starts_at->timezone(config('app.timezone'))->format('D M j, g:ia') }}@if($appointment->assignee) · {{ $appointment->assignee->name }}@endif</small>
            </a>
        @empty
            <p>Nothing on the calendar. <a href="{{ route('admin.schedule') }}">Open the week</a></p>
        @endforelse
    </div>
    <div class="panel">
        <h3>Open tasks</h3>
        @forelse($openTasks as $task)
            <a class="dash-row" href="{{ route('admin.jobs.show', ['job' => $task->job, 'tab' => 'tasks']) }}">
                <strong>{{ $task->title }}</strong>
                <small>{{ $task->job->number }}@if($task->due_on) · due {{ $task->due_on->format('M j') }}@endif</small>
            </a>
        @empty
            <p>No open job tasks.</p>
        @endforelse
    </div>
</div>
@endif

@if($section === 'jobs')
<div class="panel">
    <h3>Unpaid invoices</h3>
    @forelse($unpaidInvoices as $invoice)
        <a class="dash-row" href="{{ route('admin.jobs.show', ['job' => $invoice->job, 'tab' => 'invoices']) }}">
            <strong>{{ $invoice->number }}</strong>
            <span>${{ number_format((float) $invoice->amount, 2) }} · {{ $invoice->status }}</span>
            @if($invoice->due_on)<small>Due {{ $invoice->due_on->format('M j') }}</small>@endif
        </a>
    @empty
        <p>No open invoices.</p>
    @endforelse
</div>
@endif

@if($section === 'leads')
<div class="panel">
    <div class="panel-head">
        <h3>Recent leads</h3>
        <a href="{{ route('admin.leads.index') }}">All leads</a>
    </div>
    <table>
        <tr><th>Name</th><th>Type</th><th>Source</th><th>Status</th><th></th></tr>
        @foreach($recentLeads as $lead)
            <tr>
                <td>{{ $lead->name }}</td>
                <td>{{ $lead->type }}</td>
                <td>{{ $lead->source }}</td>
                <td><span class="tag tag-{{ $lead->status }}">{{ $lead->status }}</span></td>
                <td><a href="{{ route('admin.leads.show', $lead) }}">Open</a></td>
            </tr>
        @endforeach
    </table>
</div>
@endif
@endsection
