<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Prüfen auf URL-Parameter (z.B. ?locale=de)
        if ($request->has('locale')) {
            $requestLocale = $request->get('locale');
            App::setLocale($requestLocale);
            Session::put('locale', $requestLocale)->save();

            // Optional: Auch in User-Profil speichern, wenn eingeloggt
            if (Auth::check()) {
                Auth::user()->update(['locale' => $requestLocale]);
            }

            return $next($request);
        }

        // Prüfen auf Accept-Language Header
        $httpLocale = $request->getPreferredLanguage(config('app.supported_locales', [config('app.locale')]));

        // Prioritätsreihenfolge: User-Einstellung > Session > HTTP-Header > Default
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } elseif (Auth::check() && Auth::user()->locale) {
            $locale = Auth::user()->locale;
        } elseif ($httpLocale) {
            $locale = $httpLocale;
        } else {
            $locale = config('app.locale');
        }

        App::setLocale($locale);
        Session::put('locale', $locale);
        Session::save();

        Log::debug('Locale set to: ' . App::getLocale());

        return $next($request);
    }
}
