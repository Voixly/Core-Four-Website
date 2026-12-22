<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NurtureMail;
use App\Models\EmailStep;
use App\Models\Lead;
use App\Models\Setting;
use App\Services\NurtureSender;
use App\Support\MailRuntime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Request $request, NurtureSender $sender): View
    {
        $section = $this->section($request->query('section'));
        $values = [
            'office_phone' => Setting::get('office_phone', config('app.office_phone')),
            'office_address' => Setting::get('office_address', config('app.office_address')),
            'hours' => Setting::get('hours', 'Mon–Sat 7am–7pm · Emergency 24/7'),
            'notify_emails' => Setting::get('notify_emails', ''),
            'notify_phones' => Setting::get('notify_phones', ''),
            'chat_offline' => Setting::get('chat_offline', 'We are offline — leave a number and we will call you.'),
            'google_review_url' => Setting::get('google_review_url', 'https://www.google.com/search?q=Core+Four+Roofing+Tomball+TX+reviews'),
            'yelp_review_url' => Setting::get('yelp_review_url', 'https://www.yelp.com/biz/core-four-roofing-tomball-3'),
            'mail_from' => config('mail.from.address'),
        ];

        return view('admin.settings', [
            'section' => $section,
            'values' => $values,
            'mail' => $sender->snapshot(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $section = $this->section($request->input('section'));
        $rules = match ($section) {
            'office' => [
                'office_phone' => ['nullable', 'string', 'max:40'],
                'office_address' => ['nullable', 'string', 'max:255'],
                'hours' => ['nullable', 'string', 'max:190'],
                'chat_offline' => ['nullable', 'string', 'max:255'],
            ],
            'alerts' => [
                'notify_emails' => ['nullable', 'string', 'max:255'],
                'notify_phones' => ['nullable', 'string', 'max:255'],
            ],
            'reviews' => [
                'google_review_url' => ['nullable', 'url', 'max:500'],
                'yelp_review_url' => ['nullable', 'url', 'max:500'],
            ],
            default => [],
        };

        if ($rules === []) {
            return $this->mailRedirect();
        }

        foreach ($request->validate($rules) as $key => $value) {
            Setting::put($key, $value);
        }

        return redirect()
            ->route('admin.settings.edit', ['section' => $section])
            ->with('success', 'Settings saved.');
    }

    public function sendDue(NurtureSender $sender): RedirectResponse
    {
        $result = $sender->run(100, false);

        return $this->mailRedirect()->with('success', $this->runMessage($result, 'Due emails'));
    }

    public function sendOverdue(NurtureSender $sender): RedirectResponse
    {
        $result = $sender->run(100, true);

        return $this->mailRedirect()->with('success', $this->runMessage($result, 'Overdue emails'));
    }

    public function retryFailed(NurtureSender $sender): RedirectResponse
    {
        $retried = $sender->retryFailed(100);
        $result = $sender->run(100, false);

        return $this->mailRedirect()->with('success', $retried.' failed emails were queued again. '.$this->runMessage($result, 'Retry'));
    }

    public function testMail(Request $request): RedirectResponse
    {
        MailRuntime::apply();
        $email = (string) $request->user()->email;
        $step = EmailStep::query()
            ->where('is_active', true)
            ->whereHas('sequence', fn ($query) => $query->where('name', NurtureMail::RESIDENTIAL_OUTREACH)->where('is_active', true))
            ->orderBy('delay_days')
            ->first();

        if (! $step) {
            return $this->mailRedirect()->with('error', 'The residential prospect emails are not set up yet.');
        }

        $lead = new Lead([
            'name' => $request->user()->name,
            'email' => $email,
            'city' => 'Tomball',
            'type' => 'residential',
        ]);

        try {
            Mail::to($email)->send(new NurtureMail($step, $lead));
        } catch (\Throwable $e) {
            return $this->mailRedirect()->with('error', 'The test email could not be sent. '.mb_substr($e->getMessage(), 0, 180));
        }

        return $this->mailRedirect()->with('success', 'Test email sent to '.$email.'.');
    }

    private function section(mixed $section): string
    {
        return in_array($section, ['mail', 'office', 'alerts', 'reviews'], true) ? $section : 'mail';
    }

    private function mailRedirect(): RedirectResponse
    {
        return redirect()->route('admin.settings.edit', ['section' => 'mail']);
    }

    /**
     * @param  array{processed:int,sent:int,skipped:int,failed:int,held:int,reviews:int,busy:bool}  $result
     */
    private function runMessage(array $result, string $label): string
    {
        if ($result['busy']) {
            return 'Mail is already sending. Refresh in a minute.';
        }

        return $label.' checked: '.$result['processed'].' looked at, '.$result['sent'].' sent, '.$result['skipped'].' skipped, '.$result['failed'].' failed.';
    }
}
