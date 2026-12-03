<?php

namespace App\Http\Controllers;

use App\Actions\Invites\CreateInviteAction;
use App\Http\Requests\StoreInviteRequest;
use App\Models\Group;
use App\Models\Invite;
use App\Models\Venue;
use App\Notifications\InviteCancelled;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class InvitesController extends Controller
{
    public function index(Request $request): View
    {
        return view('invites.index', [
            'upcoming' => Invite::upcoming()->forInvitee($request->user())->get(),
            'past' => Invite::past()->forInvitee($request->user())->limit(30)->get(),
        ]);
    }

    public function create(Request $request, Group $group): View
    {
        return view('invites.create', [
            'group' => $group,
            'guests' => $group->members()->whereKeyNot($request->user()->id)->orderBy('name')->get(),
            'venues' => Venue::orderBy('name')->get(),
        ]);
    }

    public function store(StoreInviteRequest $request, Group $group, CreateInviteAction $createInvite): RedirectResponse
    {
        $invite = $createInvite->execute($request->user(), $request->inviteAttributes(), $request->guests());

        return to_route('invites.show', $invite)->with('status', __('Invites sent.'));
    }

    public function show(Invite $invite): View
    {
        return view('invites.show', ['invite' => $invite->load(['organizer', 'group', 'venue'])]);
    }

    public function destroy(Invite $invite): RedirectResponse
    {
        $guests = $invite->invitees()->where('user_id', '!=', $invite->organizer_id)->with('user')->get()->pluck('user');

        Notification::send($guests, new InviteCancelled($invite));

        $invite->delete();

        return to_route('invites.index')->with('status', __('Plan cancelled.'));
    }
}
