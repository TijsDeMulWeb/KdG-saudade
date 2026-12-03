<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFriendRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('befriend', $this->route('user'));
    }
}
