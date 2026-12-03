<?php

namespace App\Actions\Venues;

use App\Images\UploadedImage;
use App\Models\Venue;
use App\Models\VenuePhoto;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreVenuePhotoAction
{
    protected const int MAXIMUM_SIDE = 1600;

    public function execute(Venue $venue, UploadedFile $photo): VenuePhoto
    {
        $path = 'venues/'.Str::random(40).'.jpg';

        Storage::disk('public')->put($path, UploadedImage::toJpeg($this->fit(UploadedImage::upright($photo))));

        return $venue->photos()->create(['path' => $path]);
    }

    protected function fit(GdImage $image): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAXIMUM_SIDE / max($width, $height));

        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($targetWidth, $targetHeight);

        imagefill($target, 0, 0, (int) imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $target;
    }
}
