@extends('layouts.dashboard')

@section('title', 'Daily Fox - Histori Aktivitas')
@section('page-title', 'Histori Aktivitas')

@section('content')

    {{-- Header --}}
    <div>
        <h2 class="text-3xl font-black tracking-tight">Histori Aktivitas</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Tinjau pencapaian dan tugas yang telah Anda selesaikan sebelumnya.</p>
    </div>

    {{-- Stats Overview --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Selesai</span>
                <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                    <span class="material-symbols-outlined text-green-600 text-sm">task_alt</span>
                </div>
            </div>
            <p class="text-2xl font-bold">128 Tugas</p>
            <p class="text-green-600 text-sm font-medium mt-1">+12% dari bulan lalu</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">Rata-rata Harian</span>
                <div class="p-2 bg-primary/10 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-sm">trending_up</span>
                </div>
            </div>
            <p class="text-2xl font-bold">8 Tugas</p>
            <p class="text-green-600 text-sm font-medium mt-1">+5% peningkatan fokus</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">Efisiensi Waktu</span>
                <div class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <span class="material-symbols-outlined text-orange-600 text-sm">bolt</span>
                </div>
            </div>
            <p class="text-2xl font-bold">92%</p>
            <p class="text-red-600 text-sm font-medium mt-1">-2% dari target ideal</p>
        </div>
    </section>

    {{-- Activity List --}}
    <div class="space-y-8">

        {{-- Hari Ini --}}
        <div>
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">today</span>
                Hari Ini - {{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}
            </h3>
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Review Desain UI Dashboard</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 09:00 • Kategori: Desain</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                </div>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Meeting Koordinasi Tim Dev</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 11:30 • Kategori: Meeting</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                </div>
            </div>
        </div>

        {{-- Kemarin --}}
        <div>
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-400">event_repeat</span>
                Kemarin - {{ \Carbon\Carbon::yesterday()->translatedFormat('d F Y') }}
            </h3>
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Finalisasi Laporan Mingguan</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 16:45 • Kategori: Administrasi</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Terlambat</span>
                </div>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Slicing Landing Page</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 14:00 • Kategori: Development</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                </div>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Olahraga Sore</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 18:00 • Kategori: Kesehatan</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                </div>
            </div>
        </div>

        {{-- Lusa --}}
        <div>
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-400">calendar_month</span>
                Lusa - {{ \Carbon\Carbon::today()->subDays(2)->translatedFormat('d F Y') }}
            </h3>
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-xs">check</span>
                        </div>
                        <div>
                            <p class="font-medium line-through opacity-60">Research Kompetitor</p>
                            <p class="text-slate-400 text-xs">Selesai pukul 10:00 • Kategori: Desain</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Load More --}}
    <div class="flex justify-center">
        <button class="px-6 py-2 border border-primary text-primary font-bold rounded-lg hover:bg-primary/5 transition-colors">
            Lihat Histori Lebih Lama
        </button>
    </div>

@endsection
