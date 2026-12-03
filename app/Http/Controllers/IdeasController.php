<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class IdeasController extends Controller
{
    public function index(): View
    {
        return view('ideas.index');
    }
}
