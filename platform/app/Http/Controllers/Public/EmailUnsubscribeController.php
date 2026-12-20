<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\EmailSend;
use App\Models\Lead;
use App\Support\ResidentialEmailSchema;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EmailUnsubscribeController extends Controller
{
    public function __invoke(Lead $lead): View|Response
    {
        ResidentialEmailSchema::ensure();

        $email = strtolower(trim((string) $lead->email));
        if ($email !== '') {
            Lead::query()
                ->whereRaw('lower(email) = ?', [$email])
                ->update(['email_unsubscribed_at' => now()]);

            $ids = Lead::query()->whereRaw('lower(email) = ?', [$email])->pluck('id');
            EmailSend::query()
                ->whereIn('lead_id', $ids)
                ->where('status', 'scheduled')
                ->update(['status' => 'skipped', 'error' => 'Unsubscribed']);
        }

        if (request()->isMethod('post')) {
            return response('Unsubscribed', 200);
        }

        return view('public.unsubscribed', [
            'email' => $lead->email ?: 'this address',
        ]);
    }
}
