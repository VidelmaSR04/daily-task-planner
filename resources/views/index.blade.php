@extends('layouts.app')

@section('title', 'Daily Fox - Kelola Hari Anda dengan Ceria')

@section('content')

    {{-- Hero Section --}}
    <div class="@container max-w-7xl mx-auto">
        <div class="flex flex-col gap-10 px-6 py-12 @[864px]:flex-row @[864px]:items-center @[864px]:py-20 lg:px-20">
            <div class="flex flex-col gap-8 @[864px]:w-1/2">
                <div class="flex flex-col gap-4">
                    <span class="px-4 py-1 rounded-full bg-primary/10 text-primary text-sm font-bold w-fit">
                        Asisten Produktivitas Anda
                    </span>
                    <h1 class="text-accent-brown dark:text-slate-50 text-5xl font-black leading-tight tracking-[-0.03em] @[1280px]:text-6xl">
                        Kelola Hari Anda dengan Ceria
                    </h1>
                    <p class="text-accent-brown/80 dark:text-slate-300 text-lg font-normal leading-relaxed max-w-[540px]">
                        Atur jadwal harianmu dengan lebih terorganisir dan menyenangkan bersama asisten rubah ceria kami. Produktivitas tidak pernah se-lucu ini!
                    </p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-xl h-14 px-8 bg-primary text-white text-base font-bold shadow-xl shadow-primary/30 transition-all hover:bg-primary/90">
                        Mulai Gratis
                    </a>
                    <button class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-xl h-14 px-8 border-2 border-primary/20 bg-transparent text-primary text-base font-bold hover:bg-primary/5 transition-all">
                        Lihat Demo
                    </button>
                </div>
            </div>
            <div class="w-full @[864px]:w-1/2 flex justify-center items-center relative">
                <div class="absolute inset-0 bg-primary/10 blur-3xl rounded-full scale-75"></div>
                <div class="relative w-full aspect-square max-w-[500px] bg-cover bg-center rounded-3xl overflow-hidden shadow-2xl"
                     style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBe9AWs9tWKRfoz9nbLF_IJjxEZ0h2oxwv4IF3kWzHosXIHpFgPbaxpT7KRz_dD_pF6-BItIB1TJOWG8ZYn-cfjxKsPKLwlx8DK1Skepk4f6QKtnR1c1S94qt5TnpDx6h1MxIdKHzImZDmNT2HxXPBROMkvpDO0HXY5HGL_6Gr18mAFGMtEC6t2km217pLRLcSaVEM05LzgicPQshN2MYY3X58S5futGr_9qOeqbQgcwRm3UxGduXX_iTFGQYLIi4yr3V8FOktAnKnk');"
                     role="img"
                     aria-label="Ilustrasi rubah kartun yang ceria sedang memegang buku catatan">
                </div>
            </div>
        </div>
    </div>

    {{-- Fitur Section --}}
    <div class="py-20 bg-white/50 dark:bg-background-dark/50" id="fitur">
        <div class="max-w-7xl mx-auto px-6 lg:px-20">
            <div class="flex flex-col gap-4 mb-16 text-center">
                <h2 class="text-accent-brown dark:text-white text-3xl font-bold tracking-tight md:text-4xl">
                    Fitur Unggulan Kami
                </h2>
                <p class="text-accent-brown/70 dark:text-slate-400 text-lg max-w-2xl mx-auto">
                    Segala hal yang Anda butuhkan untuk tetap produktif setiap hari tanpa merasa tertekan.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Fitur 1 --}}
                <div class="flex flex-col gap-4 rounded-2xl border border-primary/10 bg-white dark:bg-slate-800/50 p-8 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">calendar_month</span>
                    </div>
                    <h3 class="text-accent-brown dark:text-white text-xl font-bold">Penjadwalan Cerdas</h3>
                    <p class="text-accent-brown/70 dark:text-slate-400 text-sm leading-relaxed">
                        Atur tugas dengan prioritas yang jelas menggunakan sistem drag-and-drop yang intuitif.
                    </p>
                </div>
                {{-- Fitur 2 --}}
                <div class="flex flex-col gap-4 rounded-2xl border border-primary/10 bg-white dark:bg-slate-800/50 p-8 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">notifications_active</span>
                    </div>
                    <h3 class="text-accent-brown dark:text-white text-xl font-bold">Notifikasi Ceria</h3>
                    <p class="text-accent-brown/70 dark:text-slate-400 text-sm leading-relaxed">
                        Dapatkan pengingat ramah dari maskot rubah agar Anda tidak melewatkan tenggat waktu penting.
                    </p>
                </div>
                {{-- Fitur 3 --}}
                <div class="flex flex-col gap-4 rounded-2xl border border-primary/10 bg-white dark:bg-slate-800/50 p-8 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">insights</span>
                    </div>
                    <h3 class="text-accent-brown dark:text-white text-xl font-bold">Analisis Produktivitas</h3>
                    <p class="text-accent-brown/70 dark:text-slate-400 text-sm leading-relaxed">
                        Pantau perkembangan tugas harian Anda dengan grafik warna-warni yang mudah dipahami.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Harga Section --}}
    <div class="py-20" id="harga">
        <div class="max-w-7xl mx-auto px-6 lg:px-20">
            <div class="text-center mb-16">
                <h2 class="text-accent-brown dark:text-white text-3xl font-bold md:text-4xl">Pilih Paket Anda</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                {{-- Paket Gratis --}}
                <div class="flex flex-col gap-6 rounded-2xl border border-primary/20 bg-background-light p-8 shadow-lg dark:bg-slate-900/40">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-accent-brown dark:text-white text-lg font-bold">Gratis</h3>
                        <div class="flex items-baseline gap-1">
                            <span class="text-accent-brown dark:text-white text-4xl font-black">Rp 0</span>
                            <span class="text-accent-brown/60 dark:text-slate-400 text-sm font-medium">/selamanya</span>
                        </div>
                    </div>
                    <a href="{{ route('register') }}" class="w-full py-3 rounded-xl bg-accent-brown/10 text-accent-brown dark:text-white font-bold hover:bg-accent-brown/20 transition-all text-center block">
                        Pilih Gratis
                    </a>
                    <ul class="space-y-4">
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Tugas harian tak terbatas
                        </li>
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            3 Daftar kategori
                        </li>
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Sinkronisasi dasar
                        </li>
                    </ul>
                </div>
                {{-- Paket Pro --}}
                <div class="flex flex-col gap-6 rounded-2xl border-2 border-primary bg-white p-8 shadow-2xl relative transform md:-translate-y-4 dark:bg-slate-800">
                    <div class="absolute top-0 right-8 -translate-y-1/2 bg-primary text-white px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
                        Terpopuler
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="text-accent-brown dark:text-white text-lg font-bold">Pro</h3>
                        <div class="flex items-baseline gap-1">
                            <span class="text-primary text-4xl font-black">Rp 29.000</span>
                            <span class="text-accent-brown/60 dark:text-slate-400 text-sm font-medium">/bulan</span>
                        </div>
                    </div>
                    <a href="{{ route('register') }}" class="w-full py-3 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/30 hover:bg-primary/90 transition-all text-center block">
                        Langganan Pro
                    </a>
                    <ul class="space-y-4">
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Semua fitur Gratis
                        </li>
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Kategori tak terbatas
                        </li>
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Analisis mendalam
                        </li>
                        <li class="flex gap-3 text-sm items-center">
                            <span class="material-symbols-outlined text-primary text-xl">check_circle</span>
                            Tanpa iklan &amp; Prioritas Support
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="bg-primary/10 py-20">
        <div class="max-w-4xl mx-auto px-6 text-center flex flex-col items-center gap-8">
            <h2 class="text-accent-brown dark:text-white text-4xl font-black leading-tight">
                Siap untuk Lebih Produktif?
            </h2>
            <p class="text-accent-brown/80 dark:text-slate-300 text-lg">
                Bergabunglah dengan ribuan pengguna yang telah mengubah hidup mereka bersama Daily Fox.
            </p>
            <a href="{{ route('register') }}" class="h-14 px-10 rounded-xl bg-primary text-white text-lg font-bold shadow-xl shadow-primary/20 hover:scale-105 transition-transform inline-block leading-[56px]">
                Daftar Sekarang Secara Gratis
            </a>
        </div>
    </div>

@endsection
