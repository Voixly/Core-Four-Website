<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\EmailClickTracker;
use App\Support\SiteSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailClickController extends Controller
{
    public function __invoke(Request $request, string $kind, int $id): RedirectResponse
    {
        $destination = EmailClickTracker::allowedDestination($request->query('to'))
            ?: SiteSeo::url('/');

        if (in_array($kind, ['send', 'review'], true) && EmailClickTracker::shouldCount($request)) {
            try {
                EmailClickTracker::record($kind, $id);
            } catch (\Throwable) {
                // The visitor still reaches the page if the click cannot be saved.
            }
        }

        return redirect()->away($destination);
    }
}
