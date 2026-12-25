<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Signs out an admin who was switched off, and keeps owner-only pages to owners ("admin:owner"). */
class AdminAccess
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        if (! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login');
        }
        abort_if($role === 'owner' && ! $request->user()->isOwner(), 403);

        return $next($request);
    }
}
