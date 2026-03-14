@extends('layouts.dashboard')

@section('title', 'Daily Fox - Catatan')
@section('page-title', 'Catatan Saya')

@section('content')

    {{-- Page Title Area --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black tracking-tight mb-2">Papan Ide &amp; Catatan</h1>
            <p class="text-slate-500 max-w-xl">Simpan draf artikel, ide proyek, belanja bulanan, dan detail tugas penting Anda secara terorganisir.</p>
        </div>
        <button class="flex items-center gap-2 px-6 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:-translate-y-0.5 transition-transform active:translate-y-0">
            <span class="material-symbols-outlined">add</span>
            Tambah Catatan Baru
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex gap-3 overflow-x-auto pb-2">
        <button class="px-5 py-2 rounded-full bg-primary text-white text-sm font-medium whitespace-nowrap">Semua</button>
        <button class="px-5 py-2 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-300 transition-colors whitespace-nowrap">Pekerjaan</button>
        <button class="px-5 py-2 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-300 transition-colors whitespace-nowrap">Pribadi</button>
        <button class="px-5 py-2 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-300 transition-colors whitespace-nowrap">Ide Proyek</button>
        <button class="px-5 py-2 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-300 transition-colors whitespace-nowrap">Draf Blog</button>
    </div>

    {{-- Notes Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        {{-- Note Item 1 - Pribadi --}}
        <div class="bg-[#fff9c4] dark:bg-yellow-900/40 p-6 rounded-xl shadow-sm border border-yellow-200/50 dark:border-yellow-700/30 flex flex-col min-h-[220px] relative group overflow-hidden">
            <div class="flex items-start justify-between mb-4">
                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-yellow-400/20 text-yellow-800 dark:text-yellow-200">Pribadi</span>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="text-slate-600 hover:text-red-500"><span class="material-symbols-outlined text-lg">delete</span></button>
                </div>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white mb-2 leading-tight">Daftar Belanja Bulanan</h3>
            <p class="text-slate-700 dark:text-slate-300 text-sm flex-1 leading-relaxed">Susu almond, telur organik, buah alpukat, kopi beans, sabun cuci piring, dan deterjen ramah lingkungan.</p>
            <div class="mt-4 pt-4 border-t border-yellow-300/50 flex items-center justify-between">
                <span class="text-[11px] text-slate-500 font-medium italic">Diperbarui: 2 jam lalu</span>
                <span class="material-symbols-outlined text-slate-400 text-lg">push_pin</span>
            </div>
        </div>

        {{-- Note Item 2 - Pekerjaan --}}
        <div class="bg-[#e3f2fd] dark:bg-blue-900/40 p-6 rounded-xl shadow-sm border border-blue-200/50 dark:border-blue-700/30 flex flex-col min-h-[220px] group">
            <div class="flex items-start justify-between mb-4">
                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-400/20 text-blue-800 dark:text-blue-200">Pekerjaan</span>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="text-slate-600 hover:text-red-500"><span class="material-symbols-outlined text-lg">delete</span></button>
                </div>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white mb-2 leading-tight">Meeting Persiapan Launching</h3>
            <p class="text-slate-700 dark:text-slate-300 text-sm flex-1 leading-relaxed">1. Review UI design final<br/>2. Alokasi budget iklan digital<br/>3. Briefing tim CS untuk handling tiket baru.</p>
            <div class="mt-4 pt-4 border-t border-blue-300/50 flex items-center justify-between">
                <span class="text-[11px] text-slate-500 font-medium italic">Diperbarui: Kemarin</span>
            </div>
        </div>

        {{-- Note Item 3 - Ide Proyek --}}
        <div class="bg-[#f3e5f5] dark:bg-purple-900/40 p-6 rounded-xl shadow-sm border border-purple-200/50 dark:border-purple-700/30 flex flex-col min-h-[220px] group">
            <div class="flex items-start justify-between mb-4">
                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-purple-400/20 text-purple-800 dark:text-purple-200">Ide Proyek</span>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="text-slate-600 hover:text-red-500"><span class="material-symbols-outlined text-lg">delete</span></button>
                </div>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white mb-2 leading-tight">Aplikasi Habit Tracker AI</h3>
            <p class="text-slate-700 dark:text-slate-300 text-sm flex-1 leading-relaxed">Gunakan LLM untuk menganalisis pola kegagalan user dalam menjaga streak kebiasaan mereka.</p>
            <div class="mt-4 pt-4 border-t border-purple-300/50 flex items-center justify-between">
                <span class="text-[11px] text-slate-500 font-medium italic">Diperbarui: 3 hari lalu</span>
            </div>
        </div>

        {{-- Note Item 4 - Draf Blog --}}
        <div class="bg-[#e8f5e9] dark:bg-green-900/40 p-6 rounded-xl shadow-sm border border-green-200/50 dark:border-green-700/30 flex flex-col min-h-[220px] group">
            <div class="flex items-start justify-between mb-4">
                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-green-400/20 text-green-800 dark:text-green-200">Draf Blog</span>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="text-slate-600 hover:text-red-500"><span class="material-symbols-outlined text-lg">delete</span></button>
                </div>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white mb-2 leading-tight">Pentingnya Deep Work</h3>
            <p class="text-slate-700 dark:text-slate-300 text-sm flex-1 leading-relaxed">Struktur artikel: Intro, 3 pilar deep work menurut Cal Newport, cara implementasi di kantor startup.</p>
            <div class="mt-4 pt-4 border-t border-green-300/50 flex items-center justify-between">
                <span class="text-[11px] text-slate-500 font-medium italic">Diperbarui: Seminggu lalu</span>
            </div>
        </div>

        {{-- Tambah Catatan Baru --}}
        <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-xl flex flex-col items-center justify-center p-6 min-h-[220px] hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all cursor-pointer group">
            <div class="bg-slate-200 dark:bg-slate-700 p-3 rounded-full mb-3 group-hover:bg-primary/20 group-hover:text-primary transition-all">
                <span class="material-symbols-outlined text-3xl">add</span>
            </div>
            <p class="font-bold text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300">Catatan Baru</p>
        </div>

    </div>

@endsection
