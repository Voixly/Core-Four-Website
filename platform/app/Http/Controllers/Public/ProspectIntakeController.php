<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\LeadService;
use App\Services\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProspectIntakeController extends Controller
{
    public function create(): View
    {
        return view('public.prospects');
    }

    public function store(Request $request, LeadService $leads, Turnstile $turnstile): View
    {
        if (! $turnstile->passes($request, 'prospect')) {
            return view('public.prospects')->withErrors([
                'cf-turnstile-response' => 'Confirm you are a person, then send the form again.',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'type' => ['required', 'in:residential,commercial,coatings'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validator->fails()) {
            return view('public.prospects')->withErrors($validator);
        }

        $data = $validator->validated();
        $lead = $leads->captureProspect($data + [
            'page_url' => $request->fullUrl(),
        ]);

        $flow = $lead->source === 'prospect'
            ? match ($lead->type) {
                'commercial' => 'commercial prospect drip',
                'coatings' => 'commercial coatings prospect drip',
                default => 'residential prospect drip',
            }
            : 'existing lead, left on its current emails';

        return view('public.prospects', [
            'saved' => $lead->name.' is saved ('.$flow.').',
        ]);
    }
}
