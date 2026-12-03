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
        $user = $request->user();

        $table = Invite::upcoming()->acceptedBy($user)->confirmed()->with('group')->first();

        return view('app.index', [
            'table' => $table,
            'invites' => Invite::upcoming()
                ->notDeclinedBy($user)
                ->when($table, fn ($invites) => $invites->whereKeyNot($table->id))
                ->limit(5)
                ->get(),
            'events' => Event::upcoming()->with(['venue.plan', 'category'])->limit(5)->get(),
        ]);
    }
}
