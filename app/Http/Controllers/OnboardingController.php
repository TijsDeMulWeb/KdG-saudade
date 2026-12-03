<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class OnboardingController extends Controller
{
    public function index(): View
    {
        return view('onboarding.index');
    }
}
