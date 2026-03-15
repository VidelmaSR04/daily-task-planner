@extends('layouts.dashboard')

@section('title', 'Daily Fox - Dashboard')
@section('page-title', 'Dashboard Utama')

@section('content')

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-600 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Welcome & Progres Harian --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col justify-center">
            <h1 class="text-4xl font-black tracking-tight mb-2">
                Halo, {{ Auth::user()->name }}! 🦊
            </h1>
            <p class="text-slate-500 text-lg">
                @if ($totalBerjalan > 0)
                    Kamu punya <span class="text-primary font-bold">{{ $totalBerjalan }} tugas</span> yang belum selesai. Semangat!
                @else
                    Semua tugas sudah selesai! 🎉
                @endif
            </p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-primary/10 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <p class="font-bold">Progres Harian</p>
                <span class="text-primary font-black">{{ $progres }}%</span>
            </div>
            <div class="w-full bg-primary/10 h-3 rounded-full overflow-hidden mb-3">
                <div class="bg-primary h-full transition-all duration-500" style="width: {{ $progres }}%"></div>
            </div>
            <p class="text-xs text-slate-500 italic">
                {{ $tugasSelesaiHariIni }} dari {{ $tugasHariIni }} tugas hari ini selesai.
            </p>
        </div>
    </section>

    {{-- Stats Widgets --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border-b-4 border-green-500 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="bg-green-100 text-green-600 p-2 rounded-lg">
                    <span class="material-symbols-outlined">task_alt</span>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">Selesai</p>
                    <p class="text-2xl font-black">{{ str_pad($totalSelesai, 2, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border-b-4 border-primary shadow-sm">
            <div class="flex items-center gap-4">
                <div class="bg-primary/10 text-primary p-2 rounded-lg">
                    <span class="material-symbols-outlined">pending</span>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">Berjalan</p>
                    <p class="text-2xl font-black">{{ str_pad($totalBerjalan, 2, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border-b-4 border-blue-500 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                    <span class="material-symbols-outlined">military_tech</span>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">Total Tugas</p>
                    <p class="text-2xl font-black">{{ str_pad($totalTugas, 2, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Tugas & Tambah Tugas --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        {{-- Task List --}}
        <div class="xl:col-span-2 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold">Daftar Tugas</h3>
                <div class="flex gap-2">
                    <a href="{{ route('dashboard') }}" class="px-3 py-1 text-xs font-bold rounded-full {{ !request('filter') ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-700' }}">Semua</a>
                    <a href="{{ route('dashboard', ['filter' => 'Penting']) }}" class="px-3 py-1 text-xs font-bold rounded-full {{ request('filter') == 'Penting' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-700' }}">Penting</a>
                    <a href="{{ route('dashboard', ['filter' => 'Rutin']) }}" class="px-3 py-1 text-xs font-bold rounded-full {{ request('filter') == 'Rutin' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-700' }}">Rutin</a>
                    <a href="{{ route('dashboard', ['filter' => 'Kerja']) }}" class="px-3 py-1 text-xs font-bold rounded-full {{ request('filter') == 'Kerja' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-700' }}">Kerja</a>
                    <a href="{{ route('dashboard', ['filter' => 'Pribadi']) }}" class="px-3 py-1 text-xs font-bold rounded-full {{ request('filter') == 'Pribadi' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-700' }}">Pribadi</a>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                @forelse ($tasks as $task)
                    @if (!request('filter') || request('filter') == $task->kategori)

                        @if ($task->tipe === 'pengingat')
                            {{-- Pengingat/Deadline Item → klik ke halaman pengingat --}}
                            <a href="{{ route('pengingat') }}" class="flex items-center gap-4 p-4 bg-red-50 dark:bg-red-900/20 rounded-xl border border-red-200 dark:border-red-800 hover:border-red-400 transition-all shadow-sm">
                                <div class="size-6 rounded-full bg-red-500 flex items-center justify-center text-white">
                                    <span class="material-symbols-outlined text-xs">alarm</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-sm">{{ $task->nama_tugas }}</h4>
                                    <p class="text-xs text-slate-400">
                                        {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                        @if($task->waktu) • Pukul {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                                    </p>
                                </div>
                                <span class="px-2 py-1 rounded bg-red-100 text-red-600 text-[10px] font-bold uppercase tracking-tight">DEADLINE</span>
                                <span class="material-symbols-outlined text-red-400 text-sm">chevron_right</span>
                            </a>

                        @elseif ($task->selesai)
                            {{-- Tugas Selesai --}}
                            <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-700 opacity-60">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="size-6 rounded-full bg-green-500 flex items-center justify-center text-white">
                                        <span class="material-symbols-outlined text-xs">check</span>
                                    </button>
                                </form>
                                <div class="flex-1">
                                    <h4 class="font-bold text-sm line-through">{{ $task->nama_tugas }}</h4>
                                    <p class="text-xs text-slate-400">
                                        {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                        @if($task->waktu) • Pukul {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                                    </p>
                                </div>
                                <span class="px-2 py-1 rounded bg-slate-200 text-slate-500 text-[10px] font-bold uppercase tracking-tight">{{ $task->kategori }}</span>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-300 hover:text-red-500">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                            </div>

                        @else
                            {{-- Tugas Belum Selesai --}}
                            <div class="group flex items-center gap-4 p-4 bg-white dark:bg-slate-800 rounded-xl border border-primary/5 hover:border-primary/30 transition-all shadow-sm">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="size-6 rounded-full border-2 border-primary/30 flex items-center justify-center hover:bg-primary/10">
                                        <span class="material-symbols-outlined text-transparent group-hover:text-primary/30 text-xs">check</span>
                                    </button>
                                </form>
                                <div class="flex-1">
                                    <h4 class="font-bold text-sm">{{ $task->nama_tugas }}</h4>
                                    <p class="text-xs text-slate-400">
                                        {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                        @if($task->waktu) • Pukul {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                                    </p>
                                </div>
                                @php
                                    $badgeColor = match($task->kategori) {
                                        'Penting'  => 'bg-orange-100 text-orange-600',
                                        'Kerja'    => 'bg-blue-100 text-blue-600',
                                        'Pribadi'  => 'bg-purple-100 text-purple-600',
                                        'Rutin'    => 'bg-green-100 text-green-600',
                                        default    => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded {{ $badgeColor }} text-[10px] font-bold uppercase tracking-tight">{{ $task->kategori }}</span>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-300 hover:text-red-500">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                    @endif
                @empty
                    <div class="flex flex-col items-center justify-center py-16 text-slate-400">
                        <span class="material-symbols-outlined text-6xl mb-4">checklist</span>
                        <p class="font-bold text-lg">Belum ada tugas</p>
                        <p class="text-sm">Tambahkan tugas pertamamu sekarang!</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tambah Tugas --}}
        <div class="flex flex-col gap-4">
            <h3 class="text-xl font-bold">Tambah Tugas</h3>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-primary/10 shadow-lg">

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="flex flex-col gap-4" method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    {{-- Tipe --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Tipe</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 p-3 rounded-xl border-2 cursor-pointer {{ old('tipe', 'tugas') == 'tugas' ? 'border-primary bg-primary/5' : 'border-slate-200' }}">
                                <input type="radio" name="tipe" value="tugas" {{ old('tipe', 'tugas') == 'tugas' ? 'checked' : '' }} class="text-primary"/>
                                <span class="text-sm font-bold">📋 Tugas</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 rounded-xl border-2 cursor-pointer {{ old('tipe') == 'pengingat' ? 'border-red-400 bg-red-50' : 'border-slate-200' }}">
                                <input type="radio" name="tipe" value="pengingat" {{ old('tipe') == 'pengingat' ? 'checked' : '' }} class="text-primary"/>
                                <span class="text-sm font-bold">🔔 Deadline</span>
                            </label>
                        </div>
                    </div>

                    {{-- Nama Tugas --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Nama Tugas</label>
                        <input
                            name="nama_tugas"
                            value="{{ old('nama_tugas') }}"
                            class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                            placeholder="Apa yang ingin kamu kerjakan?"
                            type="text"
                            required
                        />
                    </div>

                    {{-- Tanggal --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Tanggal</label>
                        <input
                            name="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                            type="date"
                            required
                        />
                    </div>

                    {{-- Waktu & Kategori --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Waktu</label>
                            <input
                                name="waktu"
                                value="{{ old('waktu') }}"
                                class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                                type="time"
                            />
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Kategori</label>
                            <select name="kategori" class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary">
                                <option {{ old('kategori') == 'Penting' ? 'selected' : '' }}>Penting</option>
                                <option {{ old('kategori') == 'Kerja'   ? 'selected' : '' }}>Kerja</option>
                                <option {{ old('kategori') == 'Pribadi' ? 'selected' : '' }}>Pribadi</option>
                                <option {{ old('kategori') == 'Rutin'   ? 'selected' : '' }}>Rutin</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-primary/30 flex items-center justify-center gap-2 mt-2">
                        <span class="material-symbols-outlined">add</span>
                        Tambah
                    </button>
                </form>
            </div>

            {{-- Saran Rubah Widget --}}
            <div class="bg-gradient-to-br from-primary to-orange-400 p-6 rounded-2xl text-white shadow-xl shadow-primary/20">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined">event</span>
                    <p class="font-bold">Saran Rubah</p>
                </div>
                <p class="text-sm leading-relaxed opacity-90">
                    "Jangan lupa istirahat sejenak setiap 50 menit bekerja agar tetap fokus dan produktif seperti rubah pemburu!"
                </p>
            </div>
        </div>

    </section>

@endsection
