<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;

class QuickCountController extends Controller
{
    public function index()
    {
        return view('quick-count');
    }

    public function data(): JsonResponse
    {
        $totalVoters = Voter::count();
        $totalVotes = Vote::count();

        return response()->json([
            'total_voters' => $totalVoters,
            'total_votes' => $totalVotes,
            'not_voted' => max(0, $totalVoters - $totalVotes),
            'participation' => $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0,
            'updated_at' => now()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s').' WIB',
            'candidates' => Candidate::query()
                ->withCount('votes')
                ->orderBy('number')
                ->get()
                ->map(fn (Candidate $candidate) => [
                    'number' => $candidate->number,
                    'chairman_name' => $candidate->chairman_name,
                    'vice_chairman_name' => $candidate->vice_chairman_name,
                    'photo_url' => $candidate->photo ? asset('storage/'.$candidate->photo) : null,
                    'votes' => $candidate->votes_count,
                    'percentage' => $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 1) : 0,
                ]),
        ]);
    }
}
