<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSociety
{
    public function handle(Request $request, Closure $next)
    {
        $society = auth()->guard('society')->user();

        if (!$society) {
            return redirect('/');
        }

        return $next($request);
    }
}
