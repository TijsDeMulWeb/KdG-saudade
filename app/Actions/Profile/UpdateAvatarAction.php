<?php

namespace App\Actions\Profile;

use App\Models\User;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class UpdateAvatarAction
{
    /** Re-encodes the upload as a square JPEG, which also drops metadata such as the GPS location. */
    public function execute(User $user, UploadedFile $photo): void
    {
        $contents = $photo->get();
        $image = $contents ? imagecreatefromstring($contents) : false;

        if (! $image) {
            throw new RuntimeException("Could not read the photo of user `{$user->id}`.");
        }

        $path = 'avatars/'.Str::random(40).'.jpg';

        Storage::disk('public')->put($path, $this->encodeSquare($this->upright($image, $photo)));

        $previousPath = $user->avatar_path;

        $user->update(['avatar_path' => $path]);

        if ($previousPath) {
            Storage::disk('public')->delete($previousPath);
        }
    }

    protected function upright(GdImage $image, UploadedFile $photo): GdImage
    {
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

    protected function encodeSquare(GdImage $image): string
    {
        $side = min(imagesx($image), imagesy($image));
        $square = imagecreatetruecolor(512, 512);

        imagefill($square, 0, 0, (int) imagecolorallocate($square, 255, 255, 255));

        imagecopyresampled(
            $square,
            $image,
            0,
            0,
            intdiv(imagesx($image) - $side, 2),
            intdiv(imagesy($image) - $side, 2),
            512,
            512,
            $side,
            $side,
        );

        ob_start();
        imagejpeg($square, null, 85);

        return (string) ob_get_clean();
    }
}
