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
        if (Auth::check() && Auth::user()->locale) {
            $userLocale = Auth::user()->locale;
            App::setLocale($userLocale);
            Session::put('locale', $userLocale); // Ensure session matches user preference
        } 
        elseif (Session::has('locale')) {
            $sessionLocale = Session::get('locale');
            App::setLocale($sessionLocale);
        }
        
        app()->setLocale(App::getLocale());
        
        return $next($request);
    }
}
