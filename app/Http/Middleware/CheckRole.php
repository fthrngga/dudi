<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        Log::warning('Akses ditolak: role tidak sesuai', [
            'user_id' => $user->id,
            'role' => $user->role,
            'path' => $request->path(),
            'required_roles' => $roles,
        ]);

        if ($user->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Halaman khusus perusahaan. Anda dialihkan.');
        }

        if ($user->isPerusahaan()) {
            return redirect()->to('/perusahaan/dashboard')->with('error', 'Halaman khusus admin. Anda dialihkan.');
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
