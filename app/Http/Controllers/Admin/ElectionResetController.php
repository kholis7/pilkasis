<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ElectionResetController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'confirmation' => ['required', 'in:RESET PEMILIHAN'],
            'password' => ['required', 'string'],
        ], [
            'confirmation.in' => 'Ketik RESET PEMILIHAN dengan tepat untuk melanjutkan.',
        ]);

        if (! Hash::check($data['password'], $request->user()->password)) {
            return back()->withErrors(['password' => 'Password admin tidak sesuai.']);
        }

        $voteCount = DB::transaction(function () {
            $count = Vote::count();
            Vote::query()->delete();
            Voter::query()->whereNotNull('voted_at')->update(['voted_at' => null, 'updated_at' => now()]);

            return $count;
        });

        return back()->with('success', "Pemilihan berhasil direset. {$voteCount} surat suara dihapus dan seluruh hak suara dipulihkan.");
    }
}
