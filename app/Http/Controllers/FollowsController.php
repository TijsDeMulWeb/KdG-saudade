<?php

namespace App\Http\Controllers;

use App\Actions\Follows\FollowUserAction;
use App\Http\Requests\StoreFollowRequest;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class FollowsController extends Controller
{
    public function store(StoreFollowRequest $request, User $user, FollowUserAction $followUser): RedirectResponse
    {
        $follow = $followUser->execute($request->user(), $user);

        $status = $follow->isPending()
            ? __('Follow request sent to :name.', ['name' => $user->name])
            : __('You now follow :name.', ['name' => $user->name]);

        return back()->with('status', $status);
    }

    public function destroy(Follow $follow): RedirectResponse
    {
        $follow->delete();

        return back()->with('status', __('Done.'));
    }
}
