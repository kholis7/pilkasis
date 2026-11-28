@extends('layouts.app')
@section('title','Masuk E-Voting OSIS')
@section('body')
<main class="relative flex min-h-screen items-center justify-center overflow-hidden p-4 md:p-8">
    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-primary-fixed blur-3xl"></div><div class="absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-blue-100 blur-3xl"></div>
    <div class="relative w-full max-w-md">
        <div class="mb-8 text-center">@if($schoolSettings->logo)<img class="mx-auto mb-4 h-20 w-20 object-contain" src="{{asset('storage/'.$schoolSettings->logo)}}">@else<div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-primary text-white"><span class="material-symbols-outlined text-4xl">how_to_vote</span></div>@endif<h1 class="text-3xl font-bold">E-Voting OSIS</h1><p class="mt-2 font-semibold text-primary">{{$schoolSettings->school_name}}</p><p class="mt-1 text-sm text-slate-500">Pemilihan Ketua dan Wakil Ketua OSIS</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_12px_40px_rgba(15,23,42,.08)] md:p-8">
            <h2 class="text-2xl font-bold">Masuk sebagai pemilih</h2><p class="mb-6 mt-2 text-sm text-slate-500">Gunakan NISN, NIP/NUPTK, atau kode pemilih yang telah terdaftar.</p>
            @if($errors->any())<div class="mb-5 flex gap-3 rounded-xl bg-error-container p-4 text-sm text-error"><span class="material-symbols-outlined">error</span><div>@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div></div>@endif
            <form method="post" action="{{ route('voter.login.store') }}">@csrf<label class="mb-2 block text-sm font-semibold" for="identity_number">Nomor Identitas Pemilih</label><div class="relative"><span class="material-symbols-outlined absolute left-4 top-3.5 text-slate-400">badge</span><input id="identity_number" name="identity_number" value="{{ old('identity_number') }}" autocomplete="off" placeholder="NISN / NIP / kode guru" class="w-full rounded-xl border-slate-300 py-3 pl-12 focus:border-primary focus:ring-primary" required autofocus></div><button class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3.5 font-semibold text-white shadow-lg shadow-primary/20 transition hover:-translate-y-0.5 hover:bg-indigo-700">Masuk ke Bilik Suara<span class="material-symbols-outlined">arrow_forward</span></button></form>
        </div><div class="mt-6 flex items-center justify-center gap-4 text-sm"><a class="font-semibold text-primary hover:underline" href="{{ route('quick-count.index') }}">Lihat Quick Count</a><span class="text-slate-300">•</span><a class="font-semibold text-primary hover:underline" href="{{ route('admin.login') }}">Masuk sebagai admin</a></div>
    </div>
</main>
@endsection
