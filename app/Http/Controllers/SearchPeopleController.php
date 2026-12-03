<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchUsersRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class SearchPeopleController extends Controller
{
    public function __invoke(SearchUsersRequest $request): View
    {
        $search = $request->validated('search');

        return view('people.search', [
            'search' => $search,
            'results' => $search ? $this->search($request->user(), $search) : null,
            'inviteLink' => route('people.show', $request->user()->username),
        ]);
    }

    /** @return Collection<int, User> */
    protected function search(User $viewer, string $search): Collection
    {
        return User::permission('use app')
            ->whereKeyNot($viewer->id)
            ->where('username', 'like', "{$search}%")
            ->withFollowStateFor($viewer)
            ->orderBy('username')
            ->limit(20)
            ->get();
    }
}
