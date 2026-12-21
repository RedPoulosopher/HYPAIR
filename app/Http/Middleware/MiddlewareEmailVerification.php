<?php

namespace App\Http\Middleware;

use App\Models\ControllerAcces;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MiddlewareEmailVerification
{
    public function handle(Request $request, Closure $next)
    {
        if(!Auth::check() or !Auth::user()->hasVerifiedEmail()){
            return redirect()->route('accueil');
        }
        return $next($request);
    }
}
