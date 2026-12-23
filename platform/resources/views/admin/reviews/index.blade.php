@extends('layouts.admin')
@section('title', 'Review Shield')
@section('meta', 'Private ratings first. Nothing auto-posts.')
@section('actions')
    <a class="btn btn-ghost" href="{{ url('/reviews/') }}" target="_blank" rel="noopener">Public review page</a>
@endsection
@section('content')
@php
    $tabs = [
        'customers' => ['label' => 'Customers', 'href' => route('admin.reviews.index', array_filter(['section' => 'customers', 'q' => request('q'), 'status' => request('status')]))],
        'invite' => ['label' => 'Invite', 'href' => route('admin.reviews.index', ['section' => 'invite'])],
        'emails' => ['label' => 'Emails', 'href' => route('admin.reviews.index', ['section' => 'emails'])],
    ];
@endphp
<div class="cards">
    <a class="stat stat-link" href="{{ route('admin.reviews.index', ['section' => 'customers', 'status' => 'held']) }}"><span>Held 1–3★</span><b>{{ $held }}</b></a>
    <a class="stat stat-link" href="{{ route('admin.reviews.index', ['section' => 'customers', 'status' => 'invited']) }}"><span>Invited 4–5★</span><b>{{ $invited }}</b></a>
    <a class="stat stat-link" href="{{ route('admin.reviews.index', ['section' => 'customers', 'status' => 'pending']) }}"><span>Waiting on rating</span><b>{{ $pending }}</b></a>
    <div class="stat"><span>Clicked Google</span><b>{{ $googleClicks }}</b></div>
    <div class="stat"><span>Email button clicks</span><b>{{ $reviewClicks['clicked'] ?? 0 }}</b><small>{{ $reviewClicks['rate_label'] ?? '—' }} click rate</small></div>
</div>

@include('admin.partials.page-tabs', ['label' => 'Review Shield sections', 'tabs' => $tabs, 'current' => $section])

@if($section === 'customers')
<div class="panel">
    <div class="panel-head">
        <h3>Customers</h3>
        <span class="page-meta">{{ $reviews->total() }} {{ $reviews->total() === 1 ? 'invite' : 'invites' }}</span>
    </div>
    <form class="filters" method="get">
        <input type="hidden" name="section" value="customers">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, city, job">
        <select name="status">
            <option value="">All statuses</option>
            @foreach(\App\Models\Review::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Filter</button>
    </form>
    @if($reviews->isEmpty())
        <p>No review invites match this filter.</p>
    @else
        <table>
            <tr>
                <th>Customer</th>
                <th>Stars</th>
                <th>City</th>
                <th>Status</th>
                <th>Public</th>
                <th></th>
            </tr>
            @foreach($reviews as $review)
                <tr>
                    <td>
                        <a href="{{ route('admin.reviews.show', $review) }}">{{ $review->name ?: 'Unnamed' }}</a>
                        <div class="page-meta">{{ $review->job ?: $review->type }}</div>
                    </td>
                    <td>{{ $review->stars ? $review->stars.'★' : '—' }}</td>
                    <td>{{ $review->city }}</td>
                    <td><span class="tag tag-{{ $review->status }}">{{ $review->status }}</span></td>
                    <td>
                        @if($review->google_clicked_at) Google @endif
                        @if($review->yelp_clicked_at) Yelp @endif
                        @if(! $review->google_clicked_at && ! $review->yelp_clicked_at) — @endif
                    </td>
                    <td><a href="{{ route('admin.reviews.show', $review) }}">Open</a></td>
                </tr>
            @endforeach
        </table>
        {{ $reviews->links() }}
    @endif
</div>
@endif

@if($section === 'invite')
<div class="grid job-split">
    <div class="panel">
        <h3>Create an invite</h3>
        <p>Make a Review Shield link after a job. Check the email box only when you want the first rating note to go out.</p>
        <form method="post" action="{{ route('admin.reviews.store') }}">
            @csrf
            <div class="form-grid">
                <label>Customer name <input name="name"></label>
                <label>Phone <input name="phone"></label>
                <label>Email <input type="email" name="email"></label>
                <label>City <input name="city"></label>
                <label class="form-span">Job / address <input name="job"></label>
                <label>Type
                    <select name="type">
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </label>
            </div>
            <label class="remember"><input type="checkbox" name="send_email" value="1"> Email them the link</label>
            <button class="btn" type="submit">Make Review Shield link</button>
        </form>
    </div>
    <div class="stack">
        <div class="panel">
            <h3>Completed JobNimbus jobs</h3>
            <p>Pull finished jobs into this list. Nothing is emailed until you send the review link.</p>
            <form method="post" action="{{ route('admin.reviews.jobnimbus') }}">
                @csrf
                <button class="btn" type="submit">Sync completed jobs</button>
            </form>
        </div>
        <div class="panel">
            <h3>Rating emails</h3>
            <p>{{ $mailsSent }} {{ $mailsSent === 1 ? 'email has' : 'emails have' }} been sent to ask for a review.@if($mailsFailed) {{ $mailsFailed }} did not send.@endif The first note goes when you check the box, or when you send everyone who is still waiting.</p>
            <form method="post" action="{{ route('admin.reviews.send-pending') }}" onsubmit="return confirm('Send the first rating note to every waiting customer who has an email and has not been emailed yet?')">
                @csrf
                <button class="btn" type="submit">Send all pending{{ $pendingUnsent ? ' ('.$pendingUnsent.')' : '' }}</button>
            </form>
        </div>
    </div>
</div>
@endif

@if($section === 'emails')
<div class="panel">
    <div class="panel-head">
        <h3>Recent rating emails</h3>
        <a href="{{ route('admin.email.index') }}">Open the review flow</a>
    </div>
    @if($mailLog->isEmpty())
        <p>No rating emails yet. Check “Email them the link” when you create an invite.</p>
    @else
        <table>
            <tr><th>When</th><th>To</th><th>Subject</th><th>Result</th><th>Clicked</th></tr>
            @foreach($mailLog as $entry)
                <tr>
                    <td>{{ optional($entry->sent_at ?? $entry->scheduled_at)->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                    <td>
                        @if($entry->review)
                            <a href="{{ route('admin.reviews.show', $entry->review) }}">{{ $entry->review->name ?: $entry->email }}</a>
                        @else
                            {{ $entry->email }}
                        @endif
                    </td>
                    <td>{{ $entry->subject }}</td>
                    <td>{{ $entry->resultLabel() }}</td>
                    <td>{{ $entry->clicked_at ? $entry->clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') : '—' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>

<div class="panel" id="review-emails">
    <h3>Review email copy</h3>
    <p>Customers get these in order. The first goes when you send the link. The later ones follow on their own and stop if the customer rates.</p>
    @if($reviewSteps->isEmpty())
        <p>The review emails are not set up yet.</p>
    @else
        <div class="email-step-list">
            @foreach($reviewSteps as $step)
                <a class="{{ (int) $openStep === (int) $step->id ? 'is-on' : '' }}" href="{{ route('admin.reviews.index', ['section' => 'emails', 'step' => $step->id]) }}">
                    <strong>{{ $step->subject }}</strong>
                    <small>Email {{ $loop->iteration }} of {{ $reviewSteps->count() }} · Day {{ $step->delay_days }} · {{ $step->is_active ? 'active' : 'paused' }}</small>
                </a>
            @endforeach
        </div>
        @foreach($reviewSteps as $step)
            @if((int) $openStep === (int) $step->id)
                <article class="email-step" id="review-email-{{ $step->id }}">
                    <p class="email-step-meta">Email {{ $loop->iteration }} of {{ $reviewSteps->count() }} · Day {{ $step->delay_days }} · {{ $step->is_active ? 'active' : 'paused' }}</p>
                    <h4>{{ $step->subject }}</h4>
                    <div class="email-step-body">{{ $step->body }}</div>
                    <p>
                        <a class="btn" href="{{ route('admin.email.edit', $step) }}">Edit</a>
                        <a href="{{ route('admin.email.preview', $step) }}" target="_blank">Preview</a>
                    </p>
                </article>
            @endif
        @endforeach
    @endif
</div>
@endif
@endsection
