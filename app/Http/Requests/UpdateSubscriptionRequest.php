<?php

namespace App\Http\Requests;

use App\Models\Plan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plan = Plan::where('key', $this->string('plan')->toString())->first();

        return $plan !== null && $this->user()->can('subscribe', $plan);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'plan' => ['required', 'string', Rule::exists(Plan::class, 'key')],
        ];
    }

    public function plan(): Plan
    {
        return Plan::findByKey($this->string('plan')->toString());
    }
}
