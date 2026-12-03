<?php

namespace App\Http\Controllers;

use App\Actions\Friends\SendFriendRequestAction;
use App\Http\Requests\SearchUsersRequest;
use App\Http\Requests\StoreFriendRequestRequest;
use App\Http\Requests\UpdateFriendRequestRequest;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

class FriendRequestsController extends Controller
{
    public function create(SearchUsersRequest $request): View
    {
        $search = $request->validated('search');

        return view('friendRequests.create', [
            'search' => $search,
            'results' => $search ? $this->search($request->user(), $search) : null,
            'inviteLink' => route('friendLinks.show', $request->user()->friend_code),
        ]);
    }

    public function store(StoreFriendRequestRequest $request, User $user, SendFriendRequestAction $sendFriendRequest): RedirectResponse
    {
        $friendship = $sendFriendRequest->execute($request->user(), $user);

        $status = $friendship->isPending()
            ? __('Request sent to :name.', ['name' => $user->name])
            : __('You and :name are friends.', ['name' => $user->name]);

        return back()->with('status', $status);
    }

    public function update(UpdateFriendRequestRequest $request, Friendship $friendship): RedirectResponse
    {
        $friendship->accept();

        return back()->with('status', __('You and :name are friends.', ['name' => $friendship->requester->name]));
    }

    public function destroy(Friendship $friendship): RedirectResponse
    {
        $friendship->delete();

        return back()->with('status', __('Request removed.'));
    }

    /** @return Collection<int, User> */
    protected function search(User $viewer, string $search): Collection
    {
        return User::permission('use app')
            ->whereKeyNot($viewer->id)
            ->where('username', 'like', "{$search}%")
            ->with([
                'sentFriendships' => fn ($friendships) => $friendships->where('addressee_id', $viewer->id),
                'receivedFriendships' => fn ($friendships) => $friendships->where('requester_id', $viewer->id),
            ])
            ->orderBy('username')
            ->limit(20)
            ->get();
    }
}
