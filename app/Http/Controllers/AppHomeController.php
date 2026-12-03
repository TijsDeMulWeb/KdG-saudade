<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AppHomeController extends Controller
{
    public function index(): View
    {
        return view('app.index');
    }
}
