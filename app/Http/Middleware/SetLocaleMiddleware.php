<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale')
            ?? (Auth::check() ? Auth::user()->locale : null)
            ?? config('app.locale', 'es');

        if (! in_array($locale, ['es', 'en'], true)) {
            $locale = 'es';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
