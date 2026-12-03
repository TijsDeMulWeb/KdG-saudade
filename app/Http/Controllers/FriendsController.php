<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('friends.index', [
            'friends' => User::friendsOf($user)->orderBy('name')->get(),
            'incomingRequests' => $user->receivedFriendships()->pending()->with('requester')->latest()->get(),
            'outgoingRequests' => $user->sentFriendships()->pending()->with('addressee')->latest()->get(),
        ]);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Friendship::between($request->user(), $user)->delete();

        return redirect()
            ->route('friends.index')
            ->with('status', __(':name is no longer your friend.', ['name' => $user->name]));
    }
}
