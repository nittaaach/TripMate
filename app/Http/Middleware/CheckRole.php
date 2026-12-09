<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            $loginRoute = ($request->is('admin') || $request->is('admin/*')) ? 'admin.login' : 'login';

            return redirect()->guest(route($loginRoute));
        }

        $userRole = $request->user()->role?->value ?? (string) $request->user()->role;

        // Allow comma-separated strings inside roles array (e.g. "admin,staff")
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $r) {
                $allowedRoles[] = trim($r);
            }
        }

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        if ($request->user()->is_active === false) {
            abort(403, 'Akun Anda sedang dinonaktifkan oleh administrator.');
        }

        return $next($request);
    }
}
