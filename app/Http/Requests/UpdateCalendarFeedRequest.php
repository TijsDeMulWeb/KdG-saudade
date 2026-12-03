<?php

namespace App\Http\Requests;

use App\Calendar\CalendarFeedException;
use App\Calendar\CalendarFeedFetcher;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCalendarFeedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageAvailability', User::class);
    }

    /** @return array<string, array<int, ValidationRule|Closure|string>> */
    public function rules(): array
    {
        return [
            'ics_url' => [
                'required',
                'string',
                'max:2000',
                function (string $attribute, mixed $value, Closure $fail) {
                    try {
                        app(CalendarFeedFetcher::class)->normalize((string) $value);
                    } catch (CalendarFeedException $exception) {
                        $fail($exception->getMessage());
                    }
                },
            ],
        ];
    }
}
