@extends('layouts.dashboard')

@section('title', 'Daily Fox - Pengingat & Deadline')
@section('page-title', 'Pengingat & Deadline')

@section('content')

    {{-- Header --}}
    <div>
        <h2 class="text-4xl font-black tracking-tight mb-2">Pengingat &amp; Deadline</h2>
        <p class="text-slate-600 dark:text-slate-400 text-lg">Pantau tugas mendesak dan batas waktu yang akan datang agar tetap on-track.</p>
    </div>

    {{-- Tabs --}}
    <div class="flex border-b border-slate-200 dark:border-slate-800 overflow-x-auto">
        <button class="px-6 py-4 text-sm font-bold text-slate-500 hover:text-primary transition-colors border-b-2 border-transparent">Semua</button>
        <button class="px-6 py-4 text-sm font-bold text-primary border-b-2 border-primary">Mendesak</button>
        <button class="px-6 py-4 text-sm font-bold text-slate-500 hover:text-primary transition-colors border-b-2 border-transparent">Mendatang</button>
        <button class="px-6 py-4 text-sm font-bold text-slate-500 hover:text-primary transition-colors border-b-2 border-transparent">Selesai</button>
    </div>

    {{-- Content --}}
    <div class="space-y-8">

        {{-- Mendesak --}}
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-500">priority_high</span>
                    Mendesak (Deadline Segera)
                </h3>
                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full uppercase tracking-wider">3 Tugas</span>
            </div>
            <div class="grid gap-4">

                {{-- Task 1 --}}
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary/10 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-primary">description</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">Revisi Laporan Keuangan</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" style="background-color: #FFB5B5; color: #7a1a1a;">Prioritas Tinggi</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">schedule</span> Hari ini, 17:00
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors text-slate-400">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    </div>
                </div>

                {{-- Task 2 --}}
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary/10 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-primary">show_chart</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">Persiapan Dek Presentasi</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" style="background-color: #FFB5B5; color: #7a1a1a;">Prioritas Tinggi</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">schedule</span> Hari ini, 20:00
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors text-slate-400">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    </div>
                </div>

                {{-- Task 3 --}}
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary/10 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-primary">mail</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">Balas Email Client Utama</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" style="background-color: #FFB5B5; color: #7a1a1a;">Prioritas Tinggi</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">schedule</span> 2 jam lagi
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors text-slate-400">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    </div>
                </div>

            </div>
        </section>

        {{-- Mendatang --}}
        <section>
            <div class="flex items-center justify-between mb-4 mt-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-500">event</span>
                    Mendatang
                </h3>
            </div>
            <div class="grid gap-4 opacity-75">
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl">
                    <div class="flex items-start gap-4">
                        <div class="bg-slate-100 dark:bg-slate-800 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-slate-500">groups</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">Rapat Koordinasi Tim</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px] font-bold uppercase">Medium</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">calendar_today</span> Besok, 09:00
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    {{-- Floating Action Button --}}
    <div class="fixed bottom-8 right-8">
        <button class="bg-primary hover:bg-primary/90 text-white flex items-center gap-2 px-6 py-4 rounded-full shadow-lg shadow-primary/30 transition-all active:scale-95">
            <span class="material-symbols-outlined">add</span>
            <span class="font-bold">Tambah Pengingat</span>
        </button>
    </div>

@endsection
