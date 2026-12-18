<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        app()->setLocale(in_array($locale, ['en', 'km'], true) ? $locale : 'en');
        \Carbon\Carbon::setLocale(app()->getLocale());

        return $next($request);
    }
}
