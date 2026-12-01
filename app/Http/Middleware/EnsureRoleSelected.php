<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('user_role')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}