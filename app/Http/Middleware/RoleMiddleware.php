<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('customer.login');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            $destination = match ($request->user()->role) {
                'admin', 'super_admin' => route('admin.dashboard'),
                'tenant', 'tenant_admin' => route('tenant.dashboard'),
                default => route('customer.home'),
            };

            return redirect()->to($destination);
        }

        return $next($request);
    }
}
