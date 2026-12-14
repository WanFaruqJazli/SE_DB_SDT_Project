<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        $role = strtolower((string) ($user->u_role ?? ''));
        $status = strtolower((string) ($user->u_acc_status ?? 'active'));

        if ($status !== 'active' || ! in_array($role, array_map('strtolower', $roles), true)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
