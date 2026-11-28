@extends('layouts.app')
@section('title','Quick Count - E-Voting OSIS')
@section('body')
<div class="flex min-h-screen flex-col bg-surface">
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 md:px-8">
            <div class="flex items-center gap-3">@if($schoolSettings->logo)<img class="h-10 w-10 object-contain" src="{{asset('storage/'.$schoolSettings->logo)}}">@else<span class="material-symbols-outlined grid h-10 w-10 place-items-center rounded-xl bg-primary text-white">monitoring</span>@endif<div><strong class="text-primary">E-Voting OSIS</strong><p class="hidden text-xs text-slate-500 sm:block">{{$schoolSettings->school_name}} · Quick Count</p></div></div>
            <a class="flex items-center gap-2 rounded-xl border border-primary px-4 py-2 text-sm font-semibold text-primary hover:bg-primary/5" href="{{ route('voter.login') }}"><span class="material-symbols-outlined text-lg">login</span>Login Pemilih</a>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 md:px-8">
        <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div><div class="mb-3 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700"><span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>LIVE</div><h1 class="text-3xl font-bold tracking-tight md:text-4xl">Quick Count Pemilihan</h1><p class="mt-2 text-on-surface-variant">Hasil perolehan suara Ketua dan Wakil Ketua OSIS secara langsung.</p></div>
            <p class="text-sm text-slate-500">Terakhir diperbarui: <strong id="updated-at">Memuat...</strong></p>
        </div>

        <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-500">Total Pemilih</p><p id="total-voters" class="mt-2 text-3xl font-bold">—</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-500">Suara Masuk</p><p id="total-votes" class="mt-2 text-3xl font-bold text-primary">—</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-500">Belum Memilih</p><p id="not-voted" class="mt-2 text-3xl font-bold">—</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-500">Partisipasi</p><p id="participation" class="mt-2 text-3xl font-bold text-emerald-600">—</p></div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-7">
            <div class="mb-6 flex items-center justify-between"><div><h2 class="text-xl font-bold md:text-2xl">Perolehan Suara</h2><p class="mt-1 text-sm text-slate-500">Persentase dihitung dari seluruh suara yang sudah masuk.</p></div><button id="refresh" class="grid h-11 w-11 place-items-center rounded-xl bg-primary-fixed text-primary hover:bg-primary/20" title="Perbarui"><span class="material-symbols-outlined">refresh</span></button></div>
            <div id="candidate-results" class="grid gap-5 lg:grid-cols-2"><div class="col-span-full py-16 text-center text-slate-500">Memuat hasil suara...</div></div>
        </section>
        <p class="mt-5 text-center text-xs text-slate-500">Quick count menampilkan data agregat dan tidak menampilkan pilihan ataupun identitas setiap pemilih.</p>
    </main>
</div>
@endsection
@push('scripts')
<script>
const resultUrl = @json(route('quick-count.data'));
const escapeHtml = value => String(value).replace(/[&<>'"]/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[char]));
async function loadQuickCount() {
    const button = document.getElementById('refresh');
    button.querySelector('span').classList.add('animate-spin');
    try {
        const response = await fetch(resultUrl, {headers: {'Accept': 'application/json'}, cache: 'no-store'});
        if (!response.ok) throw new Error('Gagal mengambil hasil');
        const data = await response.json();
        document.getElementById('total-voters').textContent = data.total_voters.toLocaleString('id-ID');
        document.getElementById('total-votes').textContent = data.total_votes.toLocaleString('id-ID');
        document.getElementById('not-voted').textContent = data.not_voted.toLocaleString('id-ID');
        document.getElementById('participation').textContent = data.participation + '%';
        document.getElementById('updated-at').textContent = data.updated_at;
        document.getElementById('candidate-results').innerHTML = data.candidates.length ? data.candidates.map(candidate => `
            <article class="rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center gap-4">
                    ${candidate.photo_url ? `<img src="${escapeHtml(candidate.photo_url)}" class="h-20 w-24 rounded-xl object-cover" alt="Foto kandidat">` : `<span class="material-symbols-outlined grid h-20 w-24 place-items-center rounded-xl bg-surface-container text-4xl text-slate-400">groups</span>`}
                    <div class="min-w-0 flex-1"><span class="rounded-full bg-primary px-2.5 py-1 text-xs font-bold text-white">No. ${String(candidate.number).padStart(2,'0')}</span><h3 class="mt-2 truncate font-bold">${escapeHtml(candidate.chairman_name)} & ${escapeHtml(candidate.vice_chairman_name)}</h3></div>
                    <div class="text-right"><p class="text-3xl font-bold text-primary">${candidate.votes.toLocaleString('id-ID')}</p><p class="text-xs text-slate-500">suara</p></div>
                </div>
                <div class="mt-5 flex items-center justify-between text-sm"><span class="font-semibold">Perolehan</span><strong>${candidate.percentage}%</strong></div>
                <div class="mt-2 h-3 overflow-hidden rounded-full bg-surface-container"><div class="h-full rounded-full bg-gradient-to-r from-primary to-indigo-400 transition-all duration-700" style="width:${candidate.percentage}%"></div></div>
            </article>`).join('') : '<div class="col-span-full py-16 text-center text-slate-500">Belum ada pasangan calon.</div>';
    } catch (error) {
        document.getElementById('updated-at').textContent = 'Gagal memperbarui';
    } finally {
        button.querySelector('span').classList.remove('animate-spin');
    }
}
document.getElementById('refresh').addEventListener('click', loadQuickCount);
loadQuickCount();
setInterval(loadQuickCount, 5000);
</script>
@endpush
