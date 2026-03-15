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
            <p class="text-2xl font-bold">{{ $totalSelesai }} Tugas</p>
            <p class="text-green-600 text-sm font-medium mt-1">Semua waktu</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">Rata-rata Harian</span>
                <div class="p-2 bg-primary/10 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-sm">trending_up</span>
                </div>
            </div>
            <p class="text-2xl font-bold">{{ $rataHarian }} Tugas</p>
            <p class="text-green-600 text-sm font-medium mt-1">Per hari aktif</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">Efisiensi</span>
                <div class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg">
                    <span class="material-symbols-outlined text-orange-600 text-sm">bolt</span>
                </div>
            </div>
            <p class="text-2xl font-bold">{{ $efisiensi }}%</p>
            <p class="text-slate-500 text-sm font-medium mt-1">Tugas selesai dari total</p>
        </div>
    </section>

    {{-- Activity List --}}
    <div class="space-y-8">

        @forelse ($historiTasks as $tanggal => $tasks)
            @php
                $date    = \Carbon\Carbon::parse($tanggal);
                $isToday = $date->isToday();
                $isYesterday = $date->isYesterday();

                if ($isToday) {
                    $label = 'Hari Ini';
                    $icon  = 'today';
                    $iconColor = 'text-primary';
                } elseif ($isYesterday) {
                    $label = 'Kemarin';
                    $icon  = 'event_repeat';
                    $iconColor = 'text-slate-400';
                } else {
                    $label = $date->translatedFormat('l');
                    $icon  = 'calendar_month';
                    $iconColor = 'text-slate-400';
                }
            @endphp

            <div>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined {{ $iconColor }}">{{ $icon }}</span>
                    {{ $label }} - {{ $date->translatedFormat('d F Y') }}
                </h3>
                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                    @foreach ($tasks as $task)
                        @php
                            // Cek apakah terlambat: waktu selesai (updated_at) setelah deadline
                            $terlambat = $task->waktu && \Carbon\Carbon::parse($task->updated_at)->format('H:i') > $task->waktu;
                        @endphp
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-6 h-6 rounded bg-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-white text-xs">check</span>
                                </div>
                                <div>
                                    <p class="font-medium line-through opacity-60">{{ $task->nama_tugas }}</p>
                                    <p class="text-slate-400 text-xs">
                                        @if($task->waktu)
                                            Selesai pukul {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} •
                                        @endif
                                        Kategori: {{ $task->kategori }}
                                        @if($task->tipe === 'pengingat')
                                            • <span class="text-red-400 font-bold">Deadline</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @if($terlambat)
                                <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Terlambat</span>
                            @else
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase tracking-wider">Tepat Waktu</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

        @empty
            <div class="flex flex-col items-center justify-center py-20 text-slate-400">
                <span class="material-symbols-outlined text-6xl mb-4">history</span>
                <p class="font-bold text-lg">Belum ada histori</p>
                <p class="text-sm">Selesaikan tugas pertamamu untuk melihat histori!</p>
            </div>
        @endforelse

    </div>

    {{-- Load More - hanya tampil kalau ada data --}}
    @if($historiTasks->isNotEmpty())
    <div class="flex justify-center">
        <button class="px-6 py-2 border border-primary text-primary font-bold rounded-lg hover:bg-primary/5 transition-colors">
            Lihat Histori Lebih Lama
        </button>
    </div>
    @endif

@endsection
