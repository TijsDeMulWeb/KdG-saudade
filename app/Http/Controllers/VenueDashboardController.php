<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VenueDashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $venue = $request->user()->venue;

        if (! $venue) {
            return to_route('venues.create');
        }

        return view('venueDashboard.index', [
            'venue' => $venue->load('plan'),
            'upcoming' => $venue->events()->upcoming()->with(['venue.plan', 'category'])->limit(5)->get(),
            'upcomingCount' => $venue->events()->upcoming()->count(),
        ]);
    }
}
