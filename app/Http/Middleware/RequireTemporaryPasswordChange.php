<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RequireTemporaryPasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user instanceof User
            && $user->isPlayer()
            && Cache::store('file')->has(User::passwordChangeRequiredCacheKey($user->id_user))
            && !$request->routeIs('player.password.change', 'player.password.update')
        ) {
            return redirect()->route('player.password.change');
        }

        return $next($request);
    }
}
