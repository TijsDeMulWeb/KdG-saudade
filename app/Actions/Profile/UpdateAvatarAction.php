<?php

namespace App\Actions\Profile;

use App\Images\UploadedImage;
use App\Models\User;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateAvatarAction
{
    public function execute(User $user, UploadedFile $photo): void
    {
        $path = 'avatars/'.Str::random(40).'.jpg';

        Storage::disk('public')->put($path, UploadedImage::toJpeg($this->square(UploadedImage::upright($photo))));

        $previousPath = $user->avatar_path;

        $user->update(['avatar_path' => $path]);

        if ($previousPath) {
            Storage::disk('public')->delete($previousPath);
        }
    }

    protected function square(GdImage $image): GdImage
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

        return $square;
    }
}
