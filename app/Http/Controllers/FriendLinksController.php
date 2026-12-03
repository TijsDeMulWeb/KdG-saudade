<?php

namespace App\Http\Controllers;

use App\Actions\Friends\ConnectFriendsAction;
use App\Http\Requests\StoreFriendLinkRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendLinksController extends Controller
{
    public function show(Request $request, User $user): View
    {
        return view('friendLinks.show', [
            'inviter' => $user,
            'alreadyFriends' => $request->user()->isFriendsWith($user),
        ]);
    }

    public function store(StoreFriendLinkRequest $request, User $user, ConnectFriendsAction $connectFriends): RedirectResponse
    {
        $connectFriends->execute($user, $request->user());

        return redirect()
            ->route('friends.index')
            ->with('status', __('You and :name are friends.', ['name' => $user->name]));
    }
}
