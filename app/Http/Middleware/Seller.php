<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Seller
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::shouldUse('seller');

        if (Auth::guard('seller')->check()) {
            return $next($request);
        }

        return redirect()->route('seller/login');
    }
}
