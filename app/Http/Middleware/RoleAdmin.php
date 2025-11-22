<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // ✅ Cek login dulu
        $user = Auth::user();

        // Jika role user tidak termasuk dalam role yang diizinkan
        if (!in_array($user->role, $roles)) {
            session()->flash('error', 'You are not authorized to access the admin page.');
            return redirect()->back();
        }

        return $next($request);
    }
}