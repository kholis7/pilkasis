<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Voter;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', ['voterCount' => Voter::count(), 'studentCount' => Voter::where('voter_type', 'student')->count(), 'teacherCount' => Voter::where('voter_type', 'teacher')->count(), 'votedCount' => Voter::whereNotNull('voted_at')->count(), 'voteCount' => Vote::count(), 'candidateCount' => Candidate::count()]);
    }
}
