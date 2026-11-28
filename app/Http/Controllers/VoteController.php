<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VoteController extends Controller
{
    public function index(Request $r)
    {
        $s = Voter::findOrFail($r->session()->get('student_id'));

        return view('voter.vote', ['student' => $s, 'candidates' => Candidate::where('is_active', true)->orderBy('number')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['candidate_id' => ['required', Rule::exists('candidates', 'id')->where('is_active', true)]]);
        DB::transaction(function () use ($r, $d) {
            $s = Voter::lockForUpdate()->findOrFail($r->session()->get('student_id'));
            abort_if($s->voted_at, 409, 'Anda sudah memilih.');
            Vote::create(['candidate_id' => $d['candidate_id']]);
            $s->update(['voted_at' => now()]);
        });
        $r->session()->forget('student_id');

        return redirect()->route('vote.success');
    }

    public function success()
    {
        return view('voter.success');
    }
}
