<?php

namespace App\Http\Controllers;

use App\Support\StoreTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreferenceController extends Controller
{
    private const ONE_YEAR_IN_MINUTES = 525600;

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'string', Rule::in(array_keys(config('store.locales')))],
            'theme' => ['required', 'string', Rule::in(StoreTheme::choices())],
        ]);

        return back()->withCookies([
            cookie('store_locale', $data['locale'], self::ONE_YEAR_IN_MINUTES),
            cookie('store_theme', $data['theme'], self::ONE_YEAR_IN_MINUTES),
        ]);
    }
}
