<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CanManagePos
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth() || !in_array(auth()->guard('web')->user()->role, ['admin', 'supervisor'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke fitur POS.');
        }

        return $next($request);
    }
}