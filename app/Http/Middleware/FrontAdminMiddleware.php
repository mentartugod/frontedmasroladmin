<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FrontAdminMiddleware
{
    
    public function handle(Request $request, Closure $next)
    {
        $user = session('user');

        if (!$user || ($user['role'] ?? null) !== 'admin') {
            return redirect()->route('inicio.index')
                ->with('error', 'Acceso solo para administradores');
        }

        return $next($request);
    }
}