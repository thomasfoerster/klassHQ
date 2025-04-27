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
        $initialLocale = App::getLocale();
        
        if (Auth::check() && Auth::user()->locale) {
            $userLocale = Auth::user()->locale;
            App::setLocale($userLocale);
            Session::put('locale', $userLocale); // Ensure session matches user preference
            Log::debug("SetLocale: User authenticated with locale: {$userLocale}");
        } 
        elseif (Session::has('locale')) {
            $sessionLocale = Session::get('locale');
            App::setLocale($sessionLocale);
            Log::debug("SetLocale: Session has locale: {$sessionLocale}");
        } else {
            Log::debug("SetLocale: No user or session locale found, using default");
        }
        
        $locale = App::getLocale();
        app()->setLocale($locale);
        
        Log::debug("SetLocale: Initial locale: {$initialLocale}, Final locale: {$locale}");
        
        return $next($request);
    }
}
