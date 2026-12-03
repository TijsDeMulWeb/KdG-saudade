<?php

namespace App\Http\Controllers;

use App\Actions\SubscribeToPlanAction;
use App\Http\Requests\UpdateSubscriptionRequest;
use Illuminate\Http\RedirectResponse;

class SubscriptionsController extends Controller
{
    public function update(UpdateSubscriptionRequest $request, SubscribeToPlanAction $subscribeToPlan): RedirectResponse
    {
        $plan = $request->plan();

        $subscribeToPlan->execute($request->user(), $plan);

        return to_route('plans.index')->with('status', __('You are on :plan now.', ['plan' => $plan->name]));
    }
}
