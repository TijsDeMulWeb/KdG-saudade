<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class VenueDashboardController extends Controller
{
    public function index(): View
    {
        return view('venueDashboard.index');
    }
}
