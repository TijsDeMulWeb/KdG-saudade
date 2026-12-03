<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateHomeAreaRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeAreaController extends Controller
{
    public function edit(Request $request): View
    {
        return view('homeArea.edit', ['user' => $request->user()]);
    }

    public function update(UpdateHomeAreaRequest $request): RedirectResponse
    {
        $request->user()->setHomeArea($request->coordinates());

        return to_route('homeArea.edit')->with('status', __('Home area saved.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->setHomeArea(null);

        return to_route('homeArea.edit')->with('status', __('Home area removed.'));
    }
}
