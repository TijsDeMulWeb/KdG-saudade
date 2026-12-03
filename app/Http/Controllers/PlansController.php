<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PlansController extends Controller
{
    public function index(Request $request): View
    {
        return view('plans.index', [
            'plans' => Plan::forAudience($request->user()->planAudience())->get(),
            'currentPlan' => $request->user()->currentPlan(),
        ]);
    }
}
