<?php

namespace App\Http\Controllers;

use App\Actions\Invites\StoreMeetupPhotoAction;
use App\Http\Requests\StoreMeetupPhotoRequest;
use App\Http\Requests\UpdateMeetupPhotoRequest;
use App\Models\Invite;
use App\Models\MeetupPhoto;
use Illuminate\Http\RedirectResponse;

class MeetupPhotosController extends Controller
{
    public function store(StoreMeetupPhotoRequest $request, Invite $invite, StoreMeetupPhotoAction $storeMeetupPhoto): RedirectResponse
    {
        $storeMeetupPhoto->execute($invite, $request->user(), $request->file('photo'));

        return to_route('invites.show', $invite)->with('status', __('Photo added.'));
    }

    public function update(UpdateMeetupPhotoRequest $request, MeetupPhoto $meetupPhoto): RedirectResponse
    {
        $meetupPhoto->update(['on_profile' => $request->boolean('on_profile')]);

        return to_route('invites.show', $meetupPhoto->invite_id)->with('status', $meetupPhoto->on_profile
            ? __('Photo shown on your profile.')
            : __('Photo removed from your profile.'));
    }

    public function destroy(MeetupPhoto $meetupPhoto): RedirectResponse
    {
        $meetupPhoto->delete();

        return to_route('invites.show', $meetupPhoto->invite_id)->with('status', __('Photo deleted.'));
    }
}
