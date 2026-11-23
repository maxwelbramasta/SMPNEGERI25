<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Sesi berakhir atau akun dinonaktifkan.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Developer atau Admin.');
        }

        return $next($request);
    }
}