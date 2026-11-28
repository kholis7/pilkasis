<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Support\XlsxReader;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.students.index', [
            'students' => $this->filtered($request)->latest()->paginate(15)->withQueryString(),
            'groups' => Voter::query()->whereNotNull('group')->distinct()->orderBy('group')->pluck('group'),
        ]);
    }

    public function create()
    {
        return view('admin.students.form', ['student' => new Voter]);
    }

    public function cards(Request $request)
    {
        return view('admin.students.cards', [
            'students' => $this->filtered($request)->orderBy('voter_type')->orderBy('group')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Voter::create($this->validated($request));

        return redirect()->route('admin.students.index')->with('success', 'Data pemilih berhasil ditambahkan.');
    }

    public function edit(Voter $student)
    {
        return view('admin.students.form', compact('student'));
    }

    public function update(Request $request, Voter $student)
    {
        $data = $this->validated($request, $student);
        if ($student->voted_at) {
            $data['identity_number'] = $student->identity_number;
            $data['voter_type'] = $student->voter_type;
        }
        $student->update($data);

        return redirect()->route('admin.students.index')->with('success', 'Data pemilih berhasil diperbarui.');
    }

    public function destroy(Voter $student)
    {
        if ($student->voted_at) {
            return back()->withErrors(['delete' => 'Pemilih yang sudah memberikan suara tidak dapat dihapus.']);
        }
        $student->delete();

        return back()->with('success', 'Data pemilih berhasil dihapus.');
    }

    public function import(Request $request, XlsxReader $reader)
    {
        $request->validate(['file' => ['required', 'file', 'extensions:xlsx', 'mimetypes:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/zip,application/octet-stream', 'max:5120']]);
        $rows = $reader->readVoters($request->file('file')->getRealPath());
        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($rows, &$created, &$updated) {
            foreach ($rows as $row) {
                $student = Voter::where('identity_number', $row['identity_number'])->first();
                if ($student) {
                    $student->update(['voter_type' => $row['voter_type'], 'name' => $row['name'], 'group' => $row['group']]);
                    $updated++;
                } else {
                    Voter::create($row);
                    $created++;
                }
            }
        });

        return redirect()->route('admin.students.index')->with('success', "Import selesai: {$created} pemilih ditambahkan dan {$updated} diperbarui.");
    }

    private function filtered(Request $request): Builder
    {
        return Voter::query()
            ->when($request->filled('search'), function (Builder $query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where(fn (Builder $query) => $query->where('identity_number', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
            })
            ->when($request->filled('group'), fn (Builder $query) => $query->where('group', $request->string('group')->toString()))
            ->when(in_array($request->type, ['student', 'teacher'], true), fn (Builder $query) => $query->where('voter_type', $request->type))
            ->when($request->status === 'voted', fn (Builder $query) => $query->whereNotNull('voted_at'))
            ->when($request->status === 'not_voted', fn (Builder $query) => $query->whereNull('voted_at'));
    }

    private function validated(Request $request, ?Voter $student = null): array
    {
        return $request->validate([
            'voter_type' => ['required', Rule::in(['student', 'teacher'])],
            'identity_number' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('voters')->ignore($student)],
            'name' => ['required', 'string', 'max:255'],
            'group' => ['required', 'string', 'max:50'],
        ]);
    }
}
