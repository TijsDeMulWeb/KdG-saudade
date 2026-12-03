<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectToHomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        if ($request->user()->can('viewVenueDashboard', User::class)) {
            return redirect()->route('venueDashboard.index');
        }

        if ($request->user()->can('viewApp', User::class) && $request->user()->needsOnboarding()) {
            return redirect()->route('onboarding.index');
        }

        return redirect()->route('app.index');
    }
}
