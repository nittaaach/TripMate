<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Symfony\Component\HttpFoundation\Response;

class TrackAdminActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        Paginator::defaultView('vendor.pagination.tripmate-admin');
        Paginator::defaultSimpleView('vendor.pagination.tripmate-admin');

        $user = $request->user();

        if ($user && ($user->isAdmin() || $user->isStaff())) {
            if (! $user->last_active_at || $user->last_active_at->lt(now()->subMinutes(5))) {
                $user->forceFill(['last_active_at' => now()])->saveQuietly();
            }
        }

        return $next($request);
    }
}
