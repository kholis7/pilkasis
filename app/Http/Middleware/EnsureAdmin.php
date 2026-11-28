<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $r, Closure $next): Response
    {
        return auth()->check() && auth()->user()->is_admin ? $next($r) : redirect()->route('admin.login');
    }
}
