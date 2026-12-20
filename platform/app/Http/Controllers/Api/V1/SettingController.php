<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends ApiController
{
    public function show(): JsonResponse
    {
        return $this->ok([
            'office_phone' => Setting::get('office_phone', config('app.office_phone')),
            'office_address' => Setting::get('office_address', config('app.office_address')),
            'hours' => Setting::get('hours', 'Mon–Sat 7am–7pm · Emergency 24/7'),
            'notify_emails' => Setting::get('notify_emails', ''),
            'notify_phones' => Setting::get('notify_phones', ''),
            'chat_offline' => Setting::get('chat_offline', 'We are offline — leave a number and we will call you.'),
            'google_review_url' => Setting::get('google_review_url', 'https://www.google.com/search?q=Core+Four+Roofing+Tomball+TX+reviews'),
            'yelp_review_url' => Setting::get('yelp_review_url', 'https://www.yelp.com/biz/core-four-roofing-tomball-3'),
            'mail_from' => config('mail.from.address'),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'office_phone' => ['nullable', 'string', 'max:40'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:190'],
            'notify_emails' => ['nullable', 'string', 'max:255'],
            'notify_phones' => ['nullable', 'string', 'max:255'],
            'chat_offline' => ['nullable', 'string', 'max:255'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
            'yelp_review_url' => ['nullable', 'url', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return $this->show();
    }
}
