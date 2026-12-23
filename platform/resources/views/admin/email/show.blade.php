@extends('layouts.admin')
@section('title', $sequence->name)
@section('content')
<p><a href="{{ route('admin.email.index') }}">All email flows</a></p>
<div class="panel">
    <h3>{{ $sequence->name }}</h3>
    <p>{{ $sequence->description }} · {{ $sequence->audience }} · {{ $sequence->is_active ? 'active' : 'paused' }}</p>
    <div class="cards mail-cards">
        <div class="stat"><span>Sent</span><b>{{ $clickStats['sent'] ?? 0 }}</b></div>
        <div class="stat"><span>Button clicks</span><b>{{ $clickStats['clicked'] ?? 0 }}</b></div>
        <div class="stat"><span>Click rate</span><b>{{ $clickStats['rate_label'] ?? '—' }}</b></div>
    </div>
    @if(str_contains(strtolower($sequence->name), 'review'))
        <p>{{ $reviewMailsSent ?? 0 }} rating {{ ($reviewMailsSent ?? 0) === 1 ? 'email has' : 'emails have' }} been sent from Review Shield. Later notes go out on their own and stop once someone rates. You can edit any of them.</p>
    @endif
    @if($sequence->steps->isEmpty())
        <p>This flow has no emails yet.</p>
    @else
        <div class="email-step-list">
            @foreach($sequence->steps as $step)
                @php $stats = $stepClicks[$step->id] ?? ['sent' => 0, 'clicked' => 0, 'rate_label' => '—']; @endphp
                <a class="{{ (int) $openStep === (int) $step->id ? 'is-on' : '' }}" href="{{ route('admin.email.show', ['sequence' => $sequence, 'step' => $step->id]) }}">
                    <strong>{{ $step->subject }}</strong>
                    <small>Day {{ $step->delay_days }} · {{ $step->is_active ? 'active' : 'paused' }} · {{ $stats['sent'] }} sent · {{ $stats['clicked'] }} clicked · {{ $stats['rate_label'] }} click rate</small>
                </a>
            @endforeach
        </div>
        @foreach($sequence->steps as $step)
            @if((int) $openStep === (int) $step->id)
                @php $stats = $stepClicks[$step->id] ?? ['sent' => 0, 'clicked' => 0, 'rate_label' => '—']; @endphp
                <article class="email-step" id="step-{{ $step->id }}">
                    <p class="email-step-meta">Day {{ $step->delay_days }} · {{ $step->is_active ? 'active' : 'paused' }} · {{ $stats['sent'] }} sent · {{ $stats['clicked'] }} clicked · {{ $stats['rate_label'] }} click rate</p>
                    <h4>{{ $step->subject }}</h4>
                    @if($step->preview)<p>{{ $step->preview }}</p>@endif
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
@endsection
