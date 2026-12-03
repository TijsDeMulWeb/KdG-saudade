<?php

namespace App\Http\Requests;

use App\Models\Group;
use App\Models\Invite;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class StoreInviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [Invite::class, $this->route('group')]);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $guestIds = $this->group()->members()->whereKeyNot($this->user()->id)->pluck('users.id');

        return [
            'title' => ['required', 'string', 'max:100'],
            'venue_id' => ['nullable', 'integer', Rule::exists('venues', 'id')],
            'location' => ['required_without:venue_id', 'nullable', 'string', 'max:160'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'note' => ['nullable', 'string', 'max:500'],
            'guests' => ['required', 'array', 'min:1'],
            'guests.*' => ['integer', Rule::in($guestIds)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'location.required_without' => __('Pick a venue or type where you meet.'),
            'guests.required' => __('Pick at least one person.'),
        ];
    }

    /** @return array<string, mixed> */
    public function inviteAttributes(): array
    {
        $venue = $this->filled('venue_id') ? Venue::findOrFail($this->integer('venue_id')) : null;

        return [
            ...$this->safe()->only(['title', 'starts_at', 'ends_at', 'note']),
            'group_id' => $this->group()->id,
            'venue_id' => $venue?->id,
            'location' => $venue->name ?? $this->string('location')->toString(),
        ];
    }

    /** @return Collection<int, User> */
    public function guests(): Collection
    {
        return User::whereKey($this->validated('guests'))->get()->toBase();
    }

    protected function group(): Group
    {
        $group = $this->route('group');

        abort_unless($group instanceof Group, 404);

        return $group;
    }
}
