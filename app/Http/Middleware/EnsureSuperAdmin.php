<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('customer.login');
        }

        // Project ini memakai role "admin" pada modul sebelumnya.
        // "super_admin" tetap didukung agar akun superadmin lama tidak terputus.
        if (!in_array($user->role, ['admin', 'super_admin'], true)) {
            $destination = in_array($user->role, ['tenant', 'tenant_admin'], true)
                ? route('tenant.dashboard')
                : route('customer.home');

            return redirect()->to($destination);
        }

        return $next($request);
    }
}
