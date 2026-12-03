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

    /** Shrinks to fit within a square and flattens transparency onto white. */
    public static function fit(GdImage $image, int $maximumSide): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, $maximumSide / max($width, $height));

        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($targetWidth, $targetHeight);

        imagefill($target, 0, 0, (int) imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $target;
    }

    /** Re-encoding as JPEG also drops metadata such as the GPS location. */
    public static function toJpeg(GdImage $image): string
    {
        ob_start();
        imagejpeg($image, null, 85);

        return (string) ob_get_clean();
    }
}
