<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     * Only admin users can access Filament admin panel.
     * Kasir users will be redirected to POS page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user instanceof User) {
            return redirect()->route('filament.admin.auth.login');
        }

        // Redirect kasir to POS page
        if ($user->isKasir()) {
            return redirect()->route('kasir.index');
        }

        if (!$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang dapat mengakses panel admin.');
        }

        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        return $next($request);
    }
}
