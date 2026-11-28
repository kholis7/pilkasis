<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CandidateController extends Controller
{
    public function index()
    {
        return view('admin.candidates.index', ['candidates' => Candidate::withCount('votes')->orderBy('number')->get()]);
    }

    public function create()
    {
        return view('admin.candidates.form', ['candidate' => new Candidate]);
    }

    public function store(Request $r)
    {
        Candidate::create($this->data($r));

        return redirect()->route('admin.candidates.index')->with('success', 'Pasangan calon berhasil ditambahkan.');
    }

    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.form', compact('candidate'));
    }

    public function update(Request $r, Candidate $candidate)
    {
        $candidate->update($this->data($r, $candidate));

        return redirect()->route('admin.candidates.index')->with('success', 'Pasangan calon berhasil diperbarui.');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->votes()->exists()) {
            return back()->withErrors(['delete' => 'Pasangan calon yang sudah mendapat suara tidak dapat dihapus. Silakan nonaktifkan.']);
        }if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }$candidate->delete();

        return back()->with('success', 'Pasangan calon berhasil dihapus.');
    }

    private function data(Request $r, ?Candidate $c = null): array
    {
        $d = $r->validate(['number' => ['required', 'integer', 'min:1', 'max:99', Rule::unique('candidates')->ignore($c)], 'chairman_name' => ['required', 'string', 'max:255'], 'vice_chairman_name' => ['required', 'string', 'max:255'], 'vision' => ['required', 'string', 'max:5000'], 'mission' => ['required', 'string', 'max:10000'], 'photo' => ['nullable', 'image', 'max:2048'], 'is_active' => ['nullable', 'boolean']]);
        $d['is_active'] = $r->boolean('is_active');
        if ($r->hasFile('photo')) {
            if ($c?->photo) {
                Storage::disk('public')->delete($c->photo);
            }$d['photo'] = $r->file('photo')->store('candidates', 'public');
        }

        return $d;
    }
}
