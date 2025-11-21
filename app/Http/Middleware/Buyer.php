<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Buyer
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::shouldUse('buyer');

        if (Auth::guard('buyer')->check()) {
            return $next($request);
        }

        return redirect()->route('buyer/login');
    }
}
