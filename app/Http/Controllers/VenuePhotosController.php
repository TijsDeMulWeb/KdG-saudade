<?php

namespace App\Http\Controllers;

use App\Actions\Venues\StoreVenuePhotoAction;
use App\Http\Requests\StoreVenuePhotoRequest;
use App\Models\VenuePhoto;
use Illuminate\Http\RedirectResponse;

class VenuePhotosController extends Controller
{
    public function store(StoreVenuePhotoRequest $request, StoreVenuePhotoAction $storeVenuePhoto): RedirectResponse
    {
        $storeVenuePhoto->execute($request->user()->venue, $request->file('photo'));

        return to_route('venues.edit')->with('status', __('Photo added.'));
    }

    public function destroy(VenuePhoto $venuePhoto): RedirectResponse
    {
        $venuePhoto->delete();

        return to_route('venues.edit')->with('status', __('Photo removed.'));
    }
}
