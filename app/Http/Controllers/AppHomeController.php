<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Invite;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AppHomeController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.index', [
            'invites' => Invite::upcoming()->notDeclinedBy($request->user())->with('invitees.status')->limit(5)->get(),
            'events' => Event::upcoming()->with(['venue.plan', 'category'])->limit(5)->get(),
        ]);
    }
}
