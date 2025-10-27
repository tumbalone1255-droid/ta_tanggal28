<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CanManageInventory
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth() || !in_array(auth()->guard('web')->user()->role, ['admin'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke fitur inventory.');
        }

        return $next($request);
    }
}