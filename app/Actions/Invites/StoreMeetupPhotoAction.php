<?php

namespace App\Actions\Invites;

use App\Images\UploadedImage;
use App\Models\Invite;
use App\Models\MeetupPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreMeetupPhotoAction
{
    protected const int MAXIMUM_SIDE = 1600;

    public function execute(Invite $invite, User $user, UploadedFile $photo): MeetupPhoto
    {
        $path = 'albums/'.Str::random(40).'.jpg';

        Storage::disk('public')->put($path, UploadedImage::toJpeg(UploadedImage::fit(UploadedImage::upright($photo), self::MAXIMUM_SIDE)));

        return $invite->photos()->create(['user_id' => $user->id, 'path' => $path]);
    }
}
