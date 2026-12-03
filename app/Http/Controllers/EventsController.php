<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function index(Request $request): View
    {
        $venue = $request->user()->venue;

        return view('events.index', [
            'upcoming' => $venue->events()->upcoming()->with(['venue.plan', 'category'])->get(),
            'past' => $venue->events()->past()->with(['venue.plan', 'category'])->limit(10)->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('events.create', [
            'event' => new Event,
            'venue' => $request->user()->venue,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $request->user()->venue->events()->create($request->eventAttributes());

        return to_route('events.index')->with('status', __('Event published.'));
    }

    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'venue' => $event->venue,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->eventAttributes());

        return to_route('events.index')->with('status', __('Event saved.'));
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return to_route('events.index')->with('status', __('Event deleted.'));
    }
}
