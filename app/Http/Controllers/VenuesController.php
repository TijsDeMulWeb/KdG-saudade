<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVenueRequest;
use App\Http\Requests\UpdateVenueRequest;
use App\Models\Category;
use App\Models\Venue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VenuesController extends Controller
{
    public function create(Request $request): View
    {
        return view('venues.create', [
            'venue' => new Venue(['name' => $request->user()->name]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreVenueRequest $request): RedirectResponse
    {
        $venue = $request->user()->venue()->create($request->safe()->except('categories'));
        $venue->categories()->sync($request->validated('categories'));

        return to_route('venues.edit')->with('status', __('Your venue is set up. Add some photos and your first event.'));
    }

    public function show(Venue $venue): View
    {
        return view('venues.show', [
            'venue' => $venue->load(['categories', 'photos']),
            'events' => $venue->events()->upcoming()->with(['venue.plan', 'category'])->get(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('venues.edit', [
            'venue' => $request->user()->venue->load(['categories', 'photos', 'plan']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateVenueRequest $request): RedirectResponse
    {
        $venue = $request->user()->venue;
        $venue->update($request->safe()->except('categories'));
        $venue->categories()->sync($request->validated('categories'));

        return to_route('venues.edit')->with('status', __('Venue saved.'));
    }
}
