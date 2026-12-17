<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetStoreLocale
{
    /** Uses the visitor's saved language, or the closest match to their phone's language. */
    public function handle(Request $request, Closure $next): Response
    {
        $locales = array_keys(config('store.locales'));
        $saved = $request->cookie('store_locale');

        app()->setLocale(in_array($saved, $locales, true) ? $saved : $request->getPreferredLanguage($locales));

        return $next($request);
    }
}
