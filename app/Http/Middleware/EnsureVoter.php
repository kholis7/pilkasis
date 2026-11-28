<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVoter
{
    public function handle(Request $r, Closure $next): Response
    {
        return $r->session()->has('student_id') ? $next($r) : redirect()->route('voter.login');
    }
}
