<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class AppHomeController extends Controller
{
    public function index(): View
    {
        return view('app.index', [
            'events' => Event::upcoming()->with(['venue.plan', 'category'])->limit(5)->get(),
        ]);
    }
}
