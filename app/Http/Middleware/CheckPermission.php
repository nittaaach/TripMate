<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user) {
            $loginRoute = ($request->is('admin') || $request->is('admin/*')) ? 'admin.login' : 'login';

            return redirect()->guest(route($loginRoute));
        }

        if (! $user->hasPermission($permission)) {
            abort(403, 'Akses ditolak. Akun Anda tidak memiliki izin untuk mengakses modul ini.');
        }

        return $next($request);
    }
}
