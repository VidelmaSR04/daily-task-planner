@extends('layouts.dashboard')

@section('title', 'Daily Fox - Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')

    {{-- Header --}}
    <div>
        <h1 class="text-4xl font-black tracking-tight mb-2">Pengaturan</h1>
        <p class="text-slate-500 dark:text-slate-400">Kelola akun, preferensi, dan pengalaman aplikasi Anda.</p>
    </div>

    <div class="space-y-12">

        {{-- Profil Pengguna --}}
        <section>
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">person</span>
                Profil Pengguna
            </h2>
            <div class="bg-white dark:bg-slate-800/50 p-6 rounded-xl border border-primary/5 shadow-sm">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="mb-6 p-3 rounded-lg bg-green-50 border border-green-200 text-green-600 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="mb-6 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('pengaturan.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Avatar & Info --}}
                    <div class="flex flex-col md:flex-row gap-8 items-start md:items-center mb-8">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-full bg-primary flex items-center justify-center text-white text-4xl font-black border-4 border-primary/20">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="space-y-1 grow">
                            <h3 class="text-lg font-bold">{{ Auth::user()->name }}</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    {{-- Form Fields --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold px-1">Nama Lengkap</label>
                            <input
                                name="name"
                                type="text"
                                value="{{ old('name', Auth::user()->name) }}"
                                class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-background-light dark:bg-slate-800 focus:ring-primary focus:border-primary px-4 py-3 @error('name') border-red-400 @enderror"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold px-1">Alamat Email</label>
                            <input
                                name="email"
                                type="email"
                                value="{{ old('email', Auth::user()->email) }}"
                                class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-background-light dark:bg-slate-800 focus:ring-primary focus:border-primary px-4 py-3 @error('email') border-red-400 @enderror"
                            />
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-sm font-semibold px-1">Kata Sandi Baru <span class="text-slate-400 font-normal">(kosongkan jika tidak ingin mengubah)</span></label>
                            <input
                                name="password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-background-light dark:bg-slate-800 focus:ring-primary focus:border-primary px-4 py-3 @error('password') border-red-400 @enderror"
                            />
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-sm font-semibold px-1">Konfirmasi Kata Sandi Baru</label>
                            <input
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi baru"
                                class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-background-light dark:bg-slate-800 focus:ring-primary focus:border-primary px-4 py-3"
                            />
                        </div>
                    </div>

                    {{-- Simpan --}}
                    <div class="flex justify-end gap-4 mt-8">
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 text-slate-600 dark:text-slate-400 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all">
                            Batalkan
                        </a>
                        <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:scale-[1.02] transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Tampilan & Tema --}}
        <section>
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">palette</span>
                Tampilan &amp; Tema
            </h2>
            <div class="bg-white dark:bg-slate-800/50 p-6 rounded-xl border border-primary/5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative cursor-pointer group">
                        <input checked class="peer sr-only" name="theme" type="radio"/>
                        <div class="p-4 rounded-xl border-2 border-slate-100 dark:border-slate-700 peer-checked:border-primary bg-slate-50 dark:bg-slate-900 transition-all">
                            <div class="flex items-center justify-between mb-4">
                                <span class="material-symbols-outlined text-primary">light_mode</span>
                                <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:bg-primary"></div>
                            </div>
                            <p class="font-bold">Mode Terang</p>
                            <p class="text-xs text-slate-500">Tampilan bersih dan cerah</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input class="peer sr-only" name="theme" type="radio"/>
                        <div class="p-4 rounded-xl border-2 border-slate-100 dark:border-slate-700 peer-checked:border-primary bg-slate-50 dark:bg-slate-900 transition-all">
                            <div class="flex items-center justify-between mb-4">
                                <span class="material-symbols-outlined text-primary">dark_mode</span>
                                <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:bg-primary"></div>
                            </div>
                            <p class="font-bold">Mode Gelap</p>
                            <p class="text-xs text-slate-500">Nyaman untuk mata di malam hari</p>
                        </div>
                    </label>
                </div>
            </div>
        </section>

        {{-- Preferensi Notifikasi --}}
        <section>
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">notifications</span>
                Preferensi Notifikasi
            </h2>
            <div class="bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm divide-y divide-slate-100 dark:divide-slate-700">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="font-bold">Pengingat Email</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Dapatkan ringkasan tugas harian melalui email.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input checked class="sr-only peer" type="checkbox"/>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="font-bold">Notifikasi Desktop</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Tampilkan pop-up notifikasi saat tugas mendekati tenggat waktu.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input checked class="sr-only peer" type="checkbox"/>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="font-bold">Pembaruan Komunitas</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Terima berita tentang fitur baru dan tips produktivitas.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input class="sr-only peer" type="checkbox"/>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
            </div>
        </section>

        {{-- Danger Zone --}}
        <section class="pt-8 border-t border-red-100 dark:border-red-900/30">
            <div class="bg-red-50 dark:bg-red-900/10 p-6 rounded-xl border border-red-100 dark:border-red-900/30">
                <h2 class="text-red-600 dark:text-red-400 font-bold mb-2">Zona Berbahaya</h2>
                <p class="text-sm text-red-500/80 mb-4">Setelah Anda menghapus akun, semua data Anda akan hilang secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                <form method="POST" action="{{ route('pengaturan.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 border border-red-200 dark:border-red-900/50 text-red-600 dark:text-red-400 text-sm font-bold rounded-lg hover:bg-red-600 hover:text-white transition-all">
                        Hapus Akun Saya
                    </button>
                </form>
            </div>
        </section>

    </div>

@endsection
