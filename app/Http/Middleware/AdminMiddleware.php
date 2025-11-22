<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Belum login → lempar ke halaman login admin
        if (!auth()->check()) {
            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Silakan login sebagai admin.']);
        }

        $user = auth()->user();

        // Role yang boleh akses area admin
        $allowedRoles = [
            'super_admin',
            'admin',
            'fo_manager',
            'frontdesk',
            'accounting',
            'night_auditor', // konsisten dengan penamaan di AuthController
        ];

        $role = $user->role ?? null;

        // Fallback: kalau masih ada kolom is_admin (versi lama)
        $legacyIsAdmin = property_exists($user, 'is_admin') ? (bool) $user->is_admin : false;

        $hasAdminRole = $role && in_array($role, $allowedRoles, true);

        if (! $hasAdminRole && ! $legacyIsAdmin) {
            abort(403, 'Anda tidak punya akses ke halaman admin.');
        }

        return $next($request);
    }
}
