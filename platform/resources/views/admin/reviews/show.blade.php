@extends('layouts.admin')
@section('title', $review->name ?: 'Review')
@section('meta', 'Review Shield · '.($review->stars ? $review->stars.'★' : 'not rated').' · '.$review->type)
@section('actions')
    @if($review->phone)<a class="btn" href="tel:{{ $review->phone }}">Call</a>@endif
    @if($review->lead_id)<a class="btn btn-ghost" href="{{ route('admin.leads.show', $review->lead_id) }}">Open lead</a>@endif
@endsection
@section('content')
<div class="split">
    <div class="stack">
        <div class="panel">
            <div class="panel-head">
                <h3>Customer</h3>
                <span class="tag tag-{{ $review->status }}">{{ $review->status }}</span>
            </div>
            <dl class="detail-list">
                <div><dt>Name</dt><dd>{{ $review->name ?: 'Unnamed customer' }}</dd></div>
                <div><dt>Phone</dt><dd>@if($review->phone)<a href="tel:{{ $review->phone }}">{{ $review->phone }}</a>@else — @endif</dd></div>
                <div><dt>Email</dt><dd>{{ $review->email ?: '—' }}</dd></div>
                <div><dt>City</dt><dd>{{ $review->city ?: '—' }}</dd></div>
                <div><dt>Job</dt><dd>{{ $review->job ?: '—' }}</dd></div>
            </dl>
            @if($review->comment)
                <p class="note-box">{{ $review->comment }}</p>
            @endif
            <label>Customer link
                <input readonly value="{{ $review->publicUrl() }}" onclick="this.select()">
            </label>
            <p class="page-meta">Share this after a job is complete. First screen is stars — not Google.</p>
            @if($review->google_clicked_at)<p>Clicked Google {{ $review->google_clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') }}</p>@endif
            @if($review->yelp_clicked_at)<p>Clicked Yelp {{ $review->yelp_clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') }}</p>@endif
        </div>
        @if($review->mailLogs->isNotEmpty())
            <div class="panel">
                <h3>Rating emails</h3>
                @foreach($review->mailLogs as $entry)
                    <p>{{ optional($entry->sent_at ?? $entry->scheduled_at)->timezone(config('app.timezone'))->format('M j, Y g:i A') }} · {{ $entry->subject }} · {{ $entry->resultLabel() }}@if($entry->clicked_at) · clicked {{ $entry->clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') }}@endif</p>
                @endforeach
            </div>
        @endif
    </div>
    <div class="panel">
        <h3>Office follow-up</h3>
        <form method="post" action="{{ route('admin.reviews.update', $review) }}">
            @csrf @method('PATCH')
            <div class="form-grid">
                <label>Status
                    <select name="status">
                        @foreach(\App\Models\Review::STATUSES as $status)
                            <option value="{{ $status }}" @selected($review->status===$status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Assign
                    <select name="assigned_to">
                        <option value="">Unassigned</option>
                        @foreach($staff as $user)
                            <option value="{{ $user->id }}" @selected($review->assigned_to===$user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label>Recovery notes
                <textarea name="recovery_notes" rows="5">{{ $review->recovery_notes }}</textarea>
            </label>
            <button class="btn" type="submit">Save</button>
        </form>
    </div>
</div>
@endsection
