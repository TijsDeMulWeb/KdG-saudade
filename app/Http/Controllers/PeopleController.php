<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('people.index', [
            'followRequests' => $user->receivedFollows()->pending()->with('follower')->latest()->get(),
            'friends' => User::friendsOf($user)->withFollowStateFor($user)->orderBy('name')->get(),
            'following' => User::whereHas('receivedFollows', fn ($follows) => $follows->where('follower_id', $user->id))
                ->whereNot(fn ($query) => $query->friendsOf($user))
                ->withFollowStateFor($user)
                ->orderBy('name')
                ->get(),
            'followers' => User::followersOf($user)
                ->whereNot(fn ($query) => $query->followedBy($user))
                ->withFollowStateFor($user)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(Request $request, User $user): View
    {
        $showsActivity = $request->user()->can('viewActivity', $user);

        return view('people.show', [
            'person' => User::withFollowStateFor($request->user())->findOrFail($user->id),
            'badges' => $showsActivity ? $user->badges()->orderByPivot('created_at')->get() : collect(),
            'photos' => $showsActivity ? $user->meetupPhotos()->onProfile()->latest()->limit(30)->get() : collect(),
        ]);
    }
}
