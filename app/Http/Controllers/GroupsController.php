<?php

namespace App\Http\Controllers;

use App\Actions\Suggestions\LogImpressionsAction;
use App\Actions\Suggestions\SuggestPlansAction;
use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Group;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupsController extends Controller
{
    public function index(Request $request): View
    {
        return view('groups.index', [
            'groups' => $request->user()->groups()->with('members')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('groups.create', [
            'friends' => User::friendsOf($request->user())->orderBy('name')->get(),
        ]);
    }

    public function store(StoreGroupRequest $request): RedirectResponse
    {
        $group = Group::create([
            'owner_id' => $request->user()->id,
            'name' => $request->validated('name'),
        ]);

        $group->syncFriends($request->validated('members'));

        return redirect()
            ->route('groups.show', $group)
            ->with('status', __('Group created.'));
    }

    public function show(
        Request $request,
        Group $group,
        SuggestPlansAction $suggestPlans,
        LogImpressionsAction $logImpressions,
    ): View {
        $suggestions = $suggestPlans->execute($group, $request->user());

        $logImpressions->execute($group, $request->user(), $suggestions);

        return view('groups.show', [
            'group' => $group,
            'members' => $group->members()->orderBy('name')->get(),
            'suggestions' => $suggestions,
            'game' => $group->openGame(),
            'invites' => $group->invites()->upcoming()->forInvitee($request->user())->get(),
        ]);
    }

    public function edit(Group $group): View
    {
        return view('groups.edit', [
            'group' => $group,
            'friends' => User::friendsOf($group->owner)->orderBy('name')->get(),
            'memberIds' => $group->members()->pluck('users.id')->all(),
        ]);
    }

    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        $group->update(['name' => $request->validated('name')]);
        $group->syncFriends($request->validated('members'));

        return redirect()
            ->route('groups.show', $group)
            ->with('status', __('Group saved.'));
    }

    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with('status', __(':name is deleted.', ['name' => $group->name]));
    }
}
