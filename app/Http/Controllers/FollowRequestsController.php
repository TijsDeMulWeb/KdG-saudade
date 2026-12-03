<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateFollowRequestRequest;
use App\Models\Follow;
use Illuminate\Http\RedirectResponse;

class FollowRequestsController extends Controller
{
    public function update(UpdateFollowRequestRequest $request, Follow $follow): RedirectResponse
    {
        $follow->accept();

        return back()->with('status', __(':name now follows you.', ['name' => $follow->follower->name]));
    }
}
