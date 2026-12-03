<?php

namespace App\Actions\Venues;

use App\Images\UploadedImage;
use App\Models\Venue;
use App\Models\VenuePhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreVenuePhotoAction
{
    protected const int MAXIMUM_SIDE = 1600;

    public function execute(Venue $venue, UploadedFile $photo): VenuePhoto
    {
        $path = 'venues/'.Str::random(40).'.jpg';

        Storage::disk('public')->put($path, UploadedImage::toJpeg(UploadedImage::fit(UploadedImage::upright($photo), self::MAXIMUM_SIDE)));

        return $venue->photos()->create(['path' => $path]);
    }
}
