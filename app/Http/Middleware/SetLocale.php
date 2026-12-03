<?php

namespace App\Http\Middleware;

use App\Enums\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** A saved choice wins, then the choice made this visit, then the browser. */
    public function handle(Request $request, Closure $next): Response
    {
        $chosen = $request->user()->locale ?? $request->session()->get('locale');

        $locale = is_string($chosen) ? Locale::tryFrom($chosen) : null;

        app()->setLocale($locale->value ?? $request->getPreferredLanguage(Locale::values()) ?? Locale::English->value);

        return $next($request);
    }
}
