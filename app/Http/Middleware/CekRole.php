<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $allowedRoles = array_map('strtolower', $roles);
        if (! in_array(strtolower((string) $user->role), $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.');
        }

        return $next($request);
    }
}
