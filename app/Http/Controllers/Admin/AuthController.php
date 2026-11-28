<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('admin.login');
    }

    public function store(Request $r)
    {
        $c = $r->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (! Auth::attempt($c) || ! Auth::user()->is_admin) {
            Auth::logout();

            return back()->withErrors(['email' => 'Email atau password admin salah.'])->onlyInput('email');
        }$r->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
