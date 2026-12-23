@extends('layouts.admin')
@section('title', 'Settings')
@section('meta', 'Mail, office details, alerts, and review links')
@section('content')
@php
    $sections = [
        'mail' => 'Mail',
        'office' => 'Office',
        'alerts' => 'Alerts',
        'reviews' => 'Reviews',
    ];
    $lastRun = $mail['last_run_at']
        ? \Illuminate\Support\Carbon::parse($mail['last_run_at'])->timezone(config('app.timezone'))->format('M j, g:i a')
        : null;
@endphp
<nav class="settings-tabs" aria-label="Settings sections">
    @foreach($sections as $key => $label)
        <a class="{{ $section === $key ? 'is-on' : '' }}" href="{{ route('admin.settings.edit', ['section' => $key]) }}" @if($section === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>

@if($section === 'mail')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Mail sending</h3>
                <p>Prospect emails queue when someone is added. Day-one notes go out first, then the later campaign emails follow their delay.</p>
            </div>
            <span class="tag {{ $mail['ready'] ? 'tag-active' : 'tag-held' }}">{{ $mail['ready'] ? 'Ready to send' : 'Not ready' }}</span>
        </div>
        <div class="mail-status">
            <div><span>Mailer</span><strong>{{ $mail['mailer'] }}</strong></div>
            <div><span>From</span><strong>{{ $mail['from'] }}</strong></div>
            <div><span>Resend key</span><strong>{{ $mail['resend_key_set'] ? 'Set' : 'Missing' }}</strong></div>
            <div><span>Last run</span><strong>{{ $lastRun ?: 'Has not run yet' }}</strong></div>
        </div>
        @if(!empty($mail['last_result']))
            <p class="page-meta">Last run checked {{ $mail['last_result']['processed'] ?? 0 }}, sent {{ $mail['last_result']['sent'] ?? 0 }}, skipped {{ $mail['last_result']['skipped'] ?? 0 }}, failed {{ $mail['last_result']['failed'] ?? 0 }}.</p>
        @endif
        @if(!empty($mail['last_error']))
            <p class="flash is-error">Last send error: {{ $mail['last_error'] }}</p>
        @endif
        @if($mail['mailer'] === 'resend' && ! $mail['resend_key_set'])
            <p class="flash is-error">Resend is the mailer, but the API key is not reaching the site. Prospect emails stay queued until RESEND_API_KEY is set.</p>
        @endif
        @if($mail['overdue'] > 0)
            <p>{{ $mail['overdue'] }} emails have been waiting more than a week. Automatic sending holds those so a long outage does not blast the whole list. Send them from here, 100 at a time.</p>
        @endif
        <div class="cards mail-cards">
            <div class="stat"><span>Due now</span><b>{{ $mail['due'] }}</b></div>
            <div class="stat"><span>Sent today</span><b>{{ $mail['sent_today'] }}</b></div>
            <div class="stat"><span>Failed</span><b>{{ $mail['failed'] }}</b></div>
            <div class="stat"><span>Overdue held</span><b>{{ $mail['overdue'] }}</b></div>
            <div class="stat"><span>Button clicks</span><b>{{ $mail['clicks']['clicked'] ?? 0 }}</b><small>{{ $mail['clicks']['clicks'] ?? 0 }} total taps</small></div>
            <div class="stat"><span>Click rate</span><b>{{ $mail['clicks']['rate_label'] ?? '—' }}</b><small>{{ $mail['clicks']['clicked'] ?? 0 }} of {{ $mail['clicks']['sent'] ?? 0 }} sent emails</small></div>
        </div>
        <div class="mail-mini">
            <span>Queued later <b>{{ $mail['later'] }}</b></span>
            <span>Still scheduled <b>{{ $mail['scheduled'] }}</b></span>
            <span>Skipped <b>{{ $mail['skipped'] }}</b></span>
            <span>Sent total <b>{{ $mail['sent_total'] }}</b></span>
        </div>
        <div class="mail-actions">
            <form method="post" action="{{ route('admin.settings.mail.send-due') }}">
                @csrf
                <button class="btn" type="submit">Send due emails now</button>
            </form>
            <form method="post" action="{{ route('admin.settings.mail.send-overdue') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">Send 100 overdue</button>
            </form>
            <form method="post" action="{{ route('admin.settings.mail.retry-failed') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">Retry failed</button>
            </form>
            <form method="post" action="{{ route('admin.settings.mail.test') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">Send a test to me</button>
            </form>
        </div>
    </div>
    <div class="panel">
        <h3>Recent prospect emails</h3>
        @if($mail['recent']->isEmpty())
            <p>No prospect emails have been queued yet.</p>
        @else
            <table>
                <tr><th>Prospect</th><th>Email</th><th>Status</th><th>Scheduled</th><th>Sent</th><th>Clicked</th></tr>
                @foreach($mail['recent'] as $send)
                    <tr>
                        <td>
                            @if($send->lead)
                                <a href="{{ route('admin.leads.show', $send->lead) }}">{{ $send->lead->name }}</a>
                            @else
                                Missing prospect
                            @endif
                            <br><span class="page-meta">{{ $send->step?->subject }}</span>
                        </td>
                        <td>{{ $send->lead?->email }}</td>
                        <td>
                            <span class="tag tag-{{ $send->status }}">{{ $send->status }}</span>
                            @if($send->error)<br><span class="page-meta">{{ $send->error }}</span>@endif
                        </td>
                        <td>{{ optional($send->scheduled_at)->timezone(config('app.timezone'))->format('M j, g:i a') }}</td>
                        <td>{{ $send->sent_at ? $send->sent_at->timezone(config('app.timezone'))->format('M j, g:i a') : '—' }}</td>
                        <td>
                            @if($send->clicked_at)
                                {{ $send->clicked_at->timezone(config('app.timezone'))->format('M j, g:i a') }}
                                @if(($send->click_count ?? 0) > 1)<br><span class="page-meta">{{ $send->click_count }} taps</span>@endif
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

@if($section === 'office')
    <div class="panel">
        <h3>Office details</h3>
        <p>These show on the public site, chat, and customer emails.</p>
        <form method="post" action="{{ route('admin.settings.update') }}">
            @csrf
            <input type="hidden" name="section" value="office">
            <div class="form-grid">
                <label>Office phone
                    <input name="office_phone" value="{{ old('office_phone', $values['office_phone']) }}">
                </label>
                <label>Hours
                    <input name="hours" value="{{ old('hours', $values['hours']) }}">
                </label>
                <label class="form-span">Office address
                    <textarea name="office_address" rows="3">{{ old('office_address', $values['office_address']) }}</textarea>
                </label>
                <label class="form-span">Chat offline message
                    <textarea name="chat_offline" rows="3">{{ old('chat_offline', $values['chat_offline']) }}</textarea>
                </label>
            </div>
            <p class="page-meta">Mail from address is set in the server environment: {{ $values['mail_from'] }}</p>
            <button class="btn" type="submit">Save office details</button>
        </form>
    </div>
@endif

@if($section === 'alerts')
    <div class="panel">
        <h3>Lead alerts</h3>
        <p>New website leads and chat messages notify these addresses and numbers.</p>
        <form method="post" action="{{ route('admin.settings.update') }}">
            @csrf
            <input type="hidden" name="section" value="alerts">
            <div class="form-grid">
                <label>Notify emails
                    <textarea name="notify_emails" rows="3" placeholder="office@example.com, owner@example.com">{{ old('notify_emails', $values['notify_emails']) }}</textarea>
                </label>
                <label>Notify phones
                    <textarea name="notify_phones" rows="3" placeholder="2815410027">{{ old('notify_phones', $values['notify_phones']) }}</textarea>
                </label>
            </div>
            <p class="page-meta">Separate multiple emails or phones with commas.</p>
            <button class="btn" type="submit">Save alerts</button>
        </form>
    </div>
@endif

@if($section === 'reviews')
    <div class="panel">
        <h3>Review links</h3>
        <p>Happy Review Shield ratings send people to these public pages.</p>
        <form method="post" action="{{ route('admin.settings.update') }}">
            @csrf
            <input type="hidden" name="section" value="reviews">
            <div class="form-grid">
                <label class="form-span">Google review URL
                    <input name="google_review_url" value="{{ old('google_review_url', $values['google_review_url']) }}">
                </label>
                <label class="form-span">Yelp review URL
                    <input name="yelp_review_url" value="{{ old('yelp_review_url', $values['yelp_review_url']) }}">
                </label>
            </div>
            <button class="btn" type="submit">Save review links</button>
        </form>
    </div>
@endif
@endsection
