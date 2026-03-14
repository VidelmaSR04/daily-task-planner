<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Daily Fox - Dashboard')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@100;300;400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ff6600",
                        "background-light": "#f8f7f5",
                        "background-dark": "#23170f",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>

    <style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
<div class="relative flex h-screen w-full overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-72 flex flex-col justify-between border-r border-primary/10 bg-white dark:bg-background-dark p-6">
        <div class="flex flex-col gap-8">
            {{-- Brand --}}
            <div class="flex items-center gap-3">
                <div class="bg-primary flex items-center justify-center rounded-xl size-10 text-white">
                    <span class="material-symbols-outlined">smart_toy</span>
                </div>
                <div class="flex flex-col">
                    <h1 class="text-primary text-lg font-bold leading-tight">Rencana Rubah</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium">Kelola harimu cerdas</p>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex flex-col gap-2">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-primary/10' }} transition-colors">
                    <span class="material-symbols-outlined text-[24px]">dashboard</span>
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
                <a href="{{ route('catatan') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('catatan') ? 'bg-primary text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-primary/10' }} transition-colors">
                    <span class="material-symbols-outlined text-[24px]">description</span>
                    <span class="text-sm font-semibold">Catatan</span>
                </a>
                <a href="{{ route('pengingat') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('pengingat') ? 'bg-primary text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-primary/10' }} transition-colors">
                    <span class="material-symbols-outlined text-[24px]">notifications</span>
                    <span class="text-sm font-semibold">Pengingat</span>
                </a>
                <a href="{{ route('histori') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('histori') ? 'bg-primary text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-primary/10' }} transition-colors">
                    <span class="material-symbols-outlined text-[24px]">history</span>
                    <span class="text-sm font-semibold">Histori</span>
                </a>
                <a href="{{ route('pengaturan') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('pengaturan') ? 'bg-primary text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-primary/10' }} transition-colors">
                    <span class="material-symbols-outlined text-[24px]">settings</span>
                    <span class="text-sm font-semibold">Pengaturan</span>
                </a>
            </nav>
        </div>

        {{-- Upgrade Card --}}
        <div class="bg-primary/10 rounded-xl p-4 flex flex-col gap-3">
            <p class="text-xs font-bold text-primary uppercase tracking-wider">Upgrade Akun</p>
            <p class="text-sm text-slate-700 dark:text-slate-200">Dapatkan fitur analisis tugas mendalam.</p>
            <button class="w-full bg-primary text-white py-2 rounded-lg text-sm font-bold shadow-lg shadow-primary/20">
                Premium
            </button>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col overflow-y-auto">

        {{-- Header --}}
        <header class="sticky top-0 z-10 flex items-center justify-between bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-primary/10 px-8 py-4">
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold">@yield('page-title', 'Dashboard Utama')</h2>
            </div>
            <div class="flex items-center gap-6">
                {{-- Search --}}
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-slate-400">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-white dark:bg-slate-800 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary w-64"
                        placeholder="Cari tugas..."
                        type="text"
                    />
                </div>
                {{-- User Info --}}
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">Free Account</p>
                    </div>
                    <div class="size-10 rounded-full bg-primary flex items-center justify-center text-white font-bold border-2 border-primary text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Keluar">
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <div class="p-8 flex flex-col gap-8 max-w-6xl mx-auto w-full">
            @yield('content')
        </div>

    </main>
</div>

@stack('scripts')
</body>
</html>
