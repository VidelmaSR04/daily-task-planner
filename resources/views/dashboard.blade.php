@extends('layouts.dashboard')

@section('title', 'Daily Fox - Dashboard')
@section('page-title', 'Dashboard Utama')

@section('content')

    {{-- Welcome & Progres Harian --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col justify-center">
            <h1 class="text-4xl font-black tracking-tight mb-2">
                Halo, {{ Auth::user()->name }}! 🦊
            </h1>
            <p class="text-slate-500 text-lg">
                Kamu punya <span class="text-primary font-bold">5 tugas mendesak</span> hari ini. Semangat!
            </p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-primary/10 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <p class="font-bold">Progres Harian</p>
                <span class="text-primary font-black">70%</span>
            </div>
            <div class="w-full bg-primary/10 h-3 rounded-full overflow-hidden mb-3">
                <div class="bg-primary h-full w-[70%]"></div>
            </div>
            <p class="text-xs text-slate-500 italic">Selesaikan 3 tugas lagi untuk mencapai target!</p>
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
                    <p class="text-2xl font-black">12</p>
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
                    <p class="text-2xl font-black">05</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border-b-4 border-blue-500 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                    <span class="material-symbols-outlined">military_tech</span>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">Total Skor</p>
                    <p class="text-2xl font-black">850</p>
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
                    <button class="px-3 py-1 text-xs font-bold rounded-full bg-primary text-white">Semua</button>
                    <button class="px-3 py-1 text-xs font-bold rounded-full bg-slate-200 dark:bg-slate-700">Penting</button>
                    <button class="px-3 py-1 text-xs font-bold rounded-full bg-slate-200 dark:bg-slate-700">Rutin</button>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                {{-- Task Item --}}
                <div class="group flex items-center gap-4 p-4 bg-white dark:bg-slate-800 rounded-xl border border-primary/5 hover:border-primary/30 transition-all shadow-sm">
                    <button class="size-6 rounded-full border-2 border-primary/30 flex items-center justify-center hover:bg-primary/10">
                        <span class="material-symbols-outlined text-transparent group-hover:text-primary/30 text-xs">check</span>
                    </button>
                    <div class="flex-1">
                        <h4 class="font-bold text-sm">Review desain UI dashboard baru</h4>
                        <p class="text-xs text-slate-400">Pukul 14:00 • Desain</p>
                    </div>
                    <span class="px-2 py-1 rounded bg-orange-100 text-orange-600 text-[10px] font-bold uppercase tracking-tight">Penting</span>
                    <button class="text-slate-300 hover:text-red-500">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>

                {{-- Task Item (Completed) --}}
                <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-700 opacity-60">
                    <div class="size-6 rounded-full bg-green-500 flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-xs">check</span>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-sm line-through">Meeting koordinasi tim dev</h4>
                        <p class="text-xs text-slate-400">Selesai 09:30</p>
                    </div>
                    <span class="px-2 py-1 rounded bg-slate-200 text-slate-500 text-[10px] font-bold uppercase tracking-tight">Rutin</span>
                </div>

                {{-- Task Item --}}
                <div class="group flex items-center gap-4 p-4 bg-white dark:bg-slate-800 rounded-xl border border-primary/5 hover:border-primary/30 transition-all shadow-sm">
                    <button class="size-6 rounded-full border-2 border-primary/30 flex items-center justify-center hover:bg-primary/10">
                        <span class="material-symbols-outlined text-transparent group-hover:text-primary/30 text-xs">check</span>
                    </button>
                    <div class="flex-1">
                        <h4 class="font-bold text-sm">Menulis laporan bulanan keuangan</h4>
                        <p class="text-xs text-slate-400">Pukul 16:00 • Administrasi</p>
                    </div>
                    <span class="px-2 py-1 rounded bg-blue-100 text-blue-600 text-[10px] font-bold uppercase tracking-tight">Kerja</span>
                    <button class="text-slate-300 hover:text-red-500">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Tambah Tugas & Widget --}}
        <div class="flex flex-col gap-4">
            <h3 class="text-xl font-bold">Tambah Tugas</h3>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-primary/10 shadow-lg">
                <form class="flex flex-col gap-4" method="POST" action="#">
                    @csrf
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Nama Tugas</label>
                        <input
                            name="nama_tugas"
                            class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                            placeholder="Apa yang ingin kamu kerjakan?"
                            type="text"
                        />
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Tanggal</label>
                        <input
                            name="tanggal"
                            class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                            type="date"
                            value="{{ date('Y-m-d') }}"
                        />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Waktu</label>
                            <input
                                name="waktu"
                                class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary"
                                type="time"
                            />
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Kategori</label>
                            <select name="kategori" class="p-3 bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary">
                                <option>Penting</option>
                                <option>Kerja</option>
                                <option>Pribadi</option>
                                <option>Rutin</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-primary/30 flex items-center justify-center gap-2 mt-2">
                        <span class="material-symbols-outlined">add</span>
                        Tambah Tugas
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
