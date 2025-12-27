<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Change the application language.
     */
    public function switchLang(Request $request, string $locale)
    {
        $supportedLocales = config('app.supported_locales');
        if (!in_array($locale, $supportedLocales)) {
            $locale = 'en';
        }

        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->locale = $locale;
            $user->save();
        }

        Session::put('locale', $locale);

        App::setLocale($locale);

        return redirect()->back();
    }
}
