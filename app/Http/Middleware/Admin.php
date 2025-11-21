<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::shouldUse('admin');

        if (Auth::guard('admin')->check()) {
            return $next($request);
        }
		
	//redirect ke route dengan name (‘admin/login’)
        return redirect()->route('admin/login');
    }
}