<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;

class VoterAuthController extends Controller
{
    public function create()
    {
        return view('voter.login');
    }

    public function store(Request $r)
    {
        $d = $r->validate(['identity_number' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.-]+$/']]);
        $s = Voter::where('identity_number', $d['identity_number'])->first();
        if (! $s) {
            return back()->withErrors(['identity_number' => 'Nomor identitas tidak terdaftar.'])->onlyInput('identity_number');
        }if ($s->voted_at) {
            return back()->withErrors(['identity_number' => 'Nomor identitas ini sudah menggunakan hak pilih.']);
        }$r->session()->regenerate();
        $r->session()->put('student_id', $s->id);

        return redirect()->route('vote.index');
    }

    public function destroy(Request $r)
    {
        $r->session()->forget('student_id');
        $r->session()->regenerateToken();

        return redirect()->route('voter.login');
    }
}
