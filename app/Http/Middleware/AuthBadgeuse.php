<?php

namespace App\Http\Middleware;

use App\Models\ControllerAcces;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
/** Authentifie la badgeuse via "Authorization: Bearer <token>". 401 JSON sinon. */
class AuthBadgeuse
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        $badgeuse = $token ? ControllerAcces::where('token', $token)->first() : null;


        if (! $badgeuse) {
            return response()->json(['message' => 'Token invalide'], 401);
        }

        $request->attributes->set('controller', $badgeuse);

        return $next($request);
    }
}
