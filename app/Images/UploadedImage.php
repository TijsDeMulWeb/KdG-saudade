<?php

namespace App\Images;

use GdImage;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class UploadedImage
{
    /** Reads an upload and turns it the way the camera was held. */
    public static function upright(UploadedFile $photo): GdImage
    {
        $contents = $photo->get();
        $image = $contents ? imagecreatefromstring($contents) : false;

        if (! $image) {
            throw new RuntimeException("Could not read the uploaded image `{$photo->getClientOriginalName()}`.");
        }

        if ($photo->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $exif = @exif_read_data($photo->getRealPath());

        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;

        if ($angle === 0) {
            return $image;
        }

        return imagerotate($image, $angle, 0) ?: $image;
    }

    /** Re-encoding as JPEG also drops metadata such as the GPS location. */
    public static function toJpeg(GdImage $image): string
    {
        ob_start();
        imagejpeg($image, null, 85);

        return (string) ob_get_clean();
    }
}
