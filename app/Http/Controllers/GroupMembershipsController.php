<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupMembershipsController extends Controller
{
    public function destroy(Request $request, Group $group): RedirectResponse
    {
        $group->members()->detach($request->user()->id);

        return redirect()
            ->route('groups.index')
            ->with('status', __('You left :name.', ['name' => $group->name]));
    }
}
