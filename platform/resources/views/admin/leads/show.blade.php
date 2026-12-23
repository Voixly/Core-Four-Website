@extends('layouts.admin')
@section('title', $lead->name)
@section('meta', ($lead->source === 'hiring' ? 'Hiring application' : $lead->typeLabel()).' · '.$lead->source.($lead->city ? ' · '.$lead->city : ''))
@section('actions')
    @if($lead->phone)<a class="btn" href="tel:{{ $lead->phone }}">Call {{ $lead->phone }}</a>@endif
    @if($emailThread = $lead->emailConversation())
        <a class="btn btn-ghost" href="{{ route('admin.chat.show', $emailThread) }}">Email thread</a>
    @endif
@endsection
@section('content')
@php
    $showJob = $lead->source !== 'hiring';
    $tabs = [
        'contact' => ['label' => 'Contact', 'href' => route('admin.leads.show', ['lead' => $lead, 'section' => 'contact'])],
    ];
    if ($showJob) {
        $tabs['job'] = ['label' => 'Job', 'href' => route('admin.leads.show', ['lead' => $lead, 'section' => 'job'])];
    }
    if ($lead->emailSends->isNotEmpty()) {
        $tabs['emails'] = ['label' => 'Emails', 'href' => route('admin.leads.show', ['lead' => $lead, 'section' => 'emails'])];
    }
    $tabs['activity'] = ['label' => 'Activity', 'href' => route('admin.leads.show', ['lead' => $lead, 'section' => 'activity'])];
    if (! array_key_exists($section, $tabs)) {
        $section = 'contact';
    }
@endphp
@include('admin.partials.page-tabs', ['label' => 'Lead sections', 'tabs' => $tabs, 'current' => $section])

@if($section === 'contact')
<div class="stack">
    <div class="panel">
        <div class="panel-head">
            <h3>Contact</h3>
            <span class="tag tag-{{ $lead->status }}">{{ $lead->status }}</span>
        </div>
        <dl class="detail-list">
            <div><dt>Email</dt><dd>{{ $lead->email ?: '—' }}</dd></div>
            <div><dt>Phone</dt><dd>@if($lead->phone)<a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>@else — @endif</dd></div>
            <div><dt>City</dt><dd>{{ trim($lead->city.' '.$lead->zip) ?: '—' }}</dd></div>
            <div><dt>Need</dt><dd>{{ $lead->need ?: '—' }}</dd></div>
        </dl>
        @if($lead->notes)
            <p class="note-box">{{ $lead->notes }}</p>
        @endif
    </div>

    <div class="panel">
        <h3>Status and owner</h3>
        <form method="post" action="{{ route('admin.leads.update', $lead) }}">
            @csrf @method('PATCH')
            <div class="form-grid">
                <label>Status
                    <select name="status">
                        @foreach(\App\Models\Lead::STATUSES as $status)
                            <option value="{{ $status }}" @selected($lead->status===$status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Assign
                    <select name="assigned_to">
                        <option value="">Unassigned</option>
                        @foreach($staff as $user)
                            <option value="{{ $user->id }}" @selected($lead->assigned_to===$user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <button class="btn" type="submit">Save</button>
        </form>
        @if($lead->source === 'prospect')
            <form method="post" action="{{ route('admin.prospects.respond', $lead) }}" class="follow-form">
                @csrf
                <p>Still on the prospect drip. When they call, email, or ask for a visit, move them into Leads. That stops the remaining emails.</p>
                <button class="btn" type="submit">They responded — make a lead</button>
            </form>
        @endif
    </div>

    <details class="spam-delete panel">
        <summary>Delete spam lead</summary>
        <form method="post" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm({{ json_encode('Delete '.$lead->name.' now? This cannot be undone.', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_THROW_ON_ERROR) }})">
            @csrf
            @method('delete')
            <p>This removes the lead, the notes, and any emails still waiting to send.@if($lead->job) Job {{ $lead->job->number }} stays.@endif</p>
            <label class="remember"><input type="checkbox" name="spam" value="1" required> This lead is spam</label>
            <label>Type DELETE
                <input name="confirm_word" required autocomplete="off" spellcheck="false" value="{{ old('confirm_word') }}">
            </label>
            <button class="btn" type="submit">Delete this lead</button>
        </form>
    </details>
</div>
@endif

@if($section === 'job' && $showJob)
<div class="stack">
    <div class="panel">
        <h3>JobNimbus</h3>
        <form method="post" action="{{ route('admin.leads.jobnimbus', $lead) }}">
            @csrf
            @if($lead->jobnimbus_contact_id)
                <p>Already in JobNimbus. Sync again if the name or phone changed.</p>
            @else
                <p>This lead stays here until you send it.</p>
            @endif
            <button class="btn btn-ghost" type="submit">Sync to JobNimbus</button>
        </form>
    </div>

    @unless($lead->source === 'prospect')
        <div class="panel">
            <h3>Job</h3>
            @if($lead->job)
                <p><a class="btn" href="{{ route('admin.jobs.show', $lead->job) }}">Open job {{ $lead->job->number }}</a></p>
            @else
                <form method="post" action="{{ route('admin.leads.jobs.store', $lead) }}">
                    @csrf
                    <div class="form-grid">
                        <label>Pipeline
                            <select name="pipeline_id" required>
                                @foreach($pipelines as $pipeline)
                                    <option value="{{ $pipeline->id }}" @selected($suggested?->id === $pipeline->id)>{{ $pipeline->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Payment
                            <select name="payment_path">
                                <option value="retail">Retail</option>
                                <option value="insurance" @selected(str_contains($lead->source.$lead->need.$lead->page_url, 'insurance') || str_contains($lead->source.$lead->need.$lead->page_url, 'storm'))>Insurance</option>
                                <option value="financing">Financing</option>
                                <option value="commercial_capex">Commercial CapEx</option>
                            </select>
                        </label>
                        <label>Urgency
                            <select name="urgency">
                                <option value="standard">Standard</option>
                                <option value="emergency">Emergency</option>
                            </select>
                        </label>
                        <label>Address <input name="address"></label>
                        <label>City <input name="city" value="{{ $lead->city }}"></label>
                        <label>ZIP <input name="zip" value="{{ $lead->zip }}"></label>
                    </div>
                    <input type="hidden" name="assigned_to" value="{{ $lead->assigned_to }}">
                    <button class="btn" type="submit">Open job on this pipeline</button>
                </form>
            @endif
            <form method="post" action="{{ route('admin.reviews.store') }}" class="follow-form">
                @csrf
                <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                <label class="remember"><input type="checkbox" name="send_email" value="1"> Email the customer</label>
                <button class="btn btn-ghost" type="submit">Ask for a Review Shield rating</button>
            </form>
        </div>
    @endunless
</div>
@endif

@if($section === 'emails')
<div class="panel">
    <h3>Campaign emails</h3>
    @if($lead->emailSends->isEmpty())
        <p>No campaign emails on this lead yet.</p>
    @else
        <table>
            <tr><th>Email</th><th>Status</th><th>Scheduled</th><th>Sent</th><th>Clicked</th></tr>
            @foreach($lead->emailSends as $send)
                <tr>
                    <td>{{ $send->step?->subject }}</td>
                    <td><span class="tag tag-{{ $send->status }}">{{ $send->status }}</span>@if($send->error)<br><span class="page-meta">{{ $send->error }}</span>@endif</td>
                    <td>{{ optional($send->scheduled_at)->timezone(config('app.timezone'))->format('M j, g:i a') }}</td>
                    <td>{{ $send->sent_at ? $send->sent_at->timezone(config('app.timezone'))->format('M j, g:i a') : '—' }}</td>
                    <td>
                        @if($send->clicked_at)
                            {{ $send->clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</div>
@endif

@if($section === 'activity')
<div class="panel">
    <h3>Activity</h3>
    <div class="activity-list">
        @forelse($lead->events as $event)
            <article>
                <strong>{{ $event->event }}</strong>
                <small>{{ $event->user?->name ?: 'System' }} · {{ $event->created_at?->timezone(config('app.timezone'))->format('M j, g:i a') }}</small>
                @if($event->body)<p>{{ $event->body }}</p>@endif
            </article>
        @empty
            <p>No activity yet.</p>
        @endforelse
    </div>
    <form method="post" action="{{ route('admin.leads.note', $lead) }}">
        @csrf
        <label>Add a note
            <textarea name="body" required placeholder="What happened on the call or visit?"></textarea>
        </label>
        <button class="btn" type="submit">Log note</button>
    </form>
</div>
@endif
@endsection
