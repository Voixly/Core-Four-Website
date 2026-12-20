@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="panel">
    <h3>Mail sending</h3>
    <p>New prospects are queued as soon as they are added. Day-one emails send after that, then the later campaign emails go out on their delay. Use this page to confirm sending is actually happening.</p>
    <div class="cards mail-cards">
        <div class="stat"><span>Due now</span><b>{{ $mail['due'] }}</b></div>
        <div class="stat"><span>Sent today</span><b>{{ $mail['sent_today'] }}</b></div>
        <div class="stat"><span>Sent total</span><b>{{ $mail['sent_total'] }}</b></div>
        <div class="stat"><span>Failed</span><b>{{ $mail['failed'] }}</b></div>
        <div class="stat"><span>Queued later</span><b>{{ $mail['later'] }}</b></div>
        <div class="stat"><span>Overdue held</span><b>{{ $mail['overdue'] }}</b></div>
        <div class="stat"><span>Skipped</span><b>{{ $mail['skipped'] }}</b></div>
        <div class="stat"><span>Still scheduled</span><b>{{ $mail['scheduled'] }}</b></div>
    </div>
    <p>
        Mailer: <strong>{{ $mail['mailer'] }}</strong>
        · From: <strong>{{ $mail['from'] }}</strong>
        · Resend key: <strong>{{ $mail['resend_key_set'] ? 'set' : 'missing' }}</strong>
        · Ready to send: <strong>{{ $mail['ready'] ? 'yes' : 'no' }}</strong>
    </p>
    <p>
        Last send run:
        <strong>{{ $mail['last_run_at'] ?: 'has not run yet' }}</strong>
        @if(!empty($mail['last_result']))
            · {{ $mail['last_result']['processed'] ?? 0 }} checked,
            {{ $mail['last_result']['sent'] ?? 0 }} sent,
            {{ $mail['last_result']['skipped'] ?? 0 }} skipped,
            {{ $mail['last_result']['failed'] ?? 0 }} failed
        @endif
    </p>
    @if(!empty($mail['last_error']))
        <p class="flash is-error">Last send error: {{ $mail['last_error'] }}</p>
    @endif
    @if($mail['mailer'] === 'resend' && ! $mail['resend_key_set'])
        <p class="flash is-error">Resend is the mailer, but the API key is not reaching the site. Prospect emails will stay queued until RESEND_API_KEY is set.</p>
    @endif
    @if($mail['overdue'] > 0)
        <p>{{ $mail['overdue'] }} emails have been waiting more than a week. Automatic sending leaves those held so a long outage does not blast the whole list. Send them from here when you want them to go out, 100 at a time.</p>
    @endif
    <div class="mail-actions">
        <form method="post" action="{{ route('admin.settings.mail.send-due') }}">
            @csrf
            <button class="btn" type="submit">Send due emails now</button>
        </form>
        <form method="post" action="{{ route('admin.settings.mail.send-overdue') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Send 100 overdue emails</button>
        </form>
        <form method="post" action="{{ route('admin.settings.mail.retry-failed') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Retry failed emails</button>
        </form>
        <form method="post" action="{{ route('admin.settings.mail.test') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Send a test to me</button>
        </form>
    </div>
    <h3>Recent prospect emails</h3>
    @if($mail['recent']->isEmpty())
        <p>No prospect emails have been queued yet.</p>
    @else
        <table>
            <tr><th>Prospect</th><th>Email</th><th>Status</th><th>Scheduled</th><th>Sent</th></tr>
            @foreach($mail['recent'] as $send)
                <tr>
                    <td>
                        @if($send->lead)
                            <a href="{{ route('admin.leads.show', $send->lead) }}">{{ $send->lead->name }}</a>
                        @else
                            Missing prospect
                        @endif
                        <br>{{ $send->step?->subject }}
                    </td>
                    <td>{{ $send->lead?->email }}</td>
                    <td>{{ $send->status }}@if($send->error)<br>{{ $send->error }}@endif</td>
                    <td>{{ $send->scheduled_at }}</td>
                    <td>{{ $send->sent_at ?: '—' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>
<div class="panel">
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        @foreach($keys as $key => $value)
            @if($key === 'mail_from')
                <p>Mail from address is set in <code>.env</code>: {{ $value }}</p>
            @else
                <label>{{ str_replace('_', ' ', $key) }}
                    @if(in_array($key, ['office_address', 'hours', 'notify_emails', 'chat_offline', 'google_review_url', 'yelp_review_url'], true))
                        <textarea name="{{ $key }}" rows="3">{{ $value }}</textarea>
                    @else
                        <input name="{{ $key }}" value="{{ $value }}">
                    @endif
                </label>
            @endif
        @endforeach
        <button class="btn" type="submit">Save settings</button>
    </form>
</div>
@endsection
