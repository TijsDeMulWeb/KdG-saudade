<?php

namespace App\Http\Requests;

use App\Models\MeetupPhoto;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreMeetupPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('viewAlbum', $this->route('invite'));
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'photo' => [
                'bail',
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
                'dimensions:max_width=5000,max_height=5000',
                function (string $attribute, mixed $value, Closure $fail) {
                    $uploaded = MeetupPhoto::where('invite_id', $this->route()?->originalParameter('invite'))
                        ->where('user_id', $this->user()->id)
                        ->count();

                    if ($uploaded >= MeetupPhoto::$maximumPerPerson) {
                        $fail(__('You can add at most :count photos to an album.', ['count' => MeetupPhoto::$maximumPerPerson]));
                    }
                },
            ],
        ];
    }
}
