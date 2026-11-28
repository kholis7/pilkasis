@extends('layouts.app')
@section('body')
<aside class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col border-r border-slate-200 bg-white px-4 py-6 md:flex">
    <div class="mb-8 flex items-center gap-3 px-3">@if($schoolSettings->logo)<img class="h-11 w-11 rounded-xl object-contain" src="{{asset('storage/'.$schoolSettings->logo)}}" alt="Logo sekolah">@else<span class="material-symbols-outlined grid h-11 w-11 place-items-center rounded-full bg-primary text-white">how_to_vote</span>@endif<div class="min-w-0"><h1 class="truncate text-xl font-bold text-primary">E-Voting OSIS</h1><p class="truncate text-xs text-slate-500">{{$schoolSettings->school_name}}</p></div></div>
    <nav class="flex flex-1 flex-col gap-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary' : 'text-slate-600 hover:bg-slate-50' }}"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
        <a href="{{ route('admin.candidates.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.candidates.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 hover:bg-slate-50' }}"><span class="material-symbols-outlined">groups</span>Pasangan Calon</a>
        <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.students.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 hover:bg-slate-50' }}"><span class="material-symbols-outlined">database</span>Data Pemilih</a>
        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.settings.*') ? 'bg-primary/10 text-primary' : 'text-slate-600 hover:bg-slate-50' }}"><span class="material-symbols-outlined">settings</span>Pengaturan Sekolah</a>
    </nav>
    <div class="border-t border-slate-200 pt-4"><div class="mb-3 flex items-center gap-3 px-4"><span class="material-symbols-outlined text-slate-500">account_circle</span><div class="min-w-0"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="truncate text-xs text-slate-500">Administrator</p></div></div><form method="post" action="{{ route('admin.logout') }}">@csrf<button class="flex w-full items-center gap-3 rounded-xl px-4 py-3 font-semibold text-error hover:bg-error-container/40"><span class="material-symbols-outlined">logout</span>Keluar</button></form></div>
</aside>
<header class="sticky top-0 z-30 flex h-16 items-center justify-between bg-primary px-4 text-white shadow md:hidden"><strong>E-Voting OSIS</strong><nav class="flex items-center gap-4"><a href="{{ route('admin.dashboard') }}" title="Dashboard"><span class="material-symbols-outlined">dashboard</span></a><a href="{{ route('admin.students.index') }}" title="Data Pemilih"><span class="material-symbols-outlined">database</span></a><a href="{{ route('admin.candidates.index') }}" title="Pasangan Calon"><span class="material-symbols-outlined">groups</span></a></nav></header>
<main class="min-h-screen px-4 py-8 md:ml-72 md:px-8"><div class="mx-auto max-w-7xl">
    @if(session('success'))<div class="mb-6 flex items-center gap-3 rounded-xl bg-emerald-50 p-4 text-emerald-700"><span class="material-symbols-outlined">check_circle</span>{{ session('success') }}</div>@endif
    @if($errors->any())<div class="mb-6 rounded-xl bg-error-container p-4 text-error"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</div></main>
@endsection
