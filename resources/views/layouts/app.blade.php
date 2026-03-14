<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Daily Fox - Kelola Hari Anda dengan Ceria')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ff6600",
                        "background-light": "#FFF5E1",
                        "background-dark": "#23170f",
                        "accent-brown": "#4A2C2A",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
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
        body {
            font-family: 'Be Vietnam Pro', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark text-accent-brown dark:text-slate-100">

    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">

            {{-- Top Navigation Bar --}}
            <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/10 px-6 py-4 lg:px-20">
                <div class="flex items-center gap-3 text-primary">
                    <span class="material-symbols-outlined text-3xl">task_alt</span>
                    <h2 class="text-accent-brown dark:text-slate-100 text-xl font-bold leading-tight tracking-tight">Daily Fox</h2>
                </div>
                <div class="flex flex-1 justify-end gap-8 items-center">
                    <nav class="hidden md:flex items-center gap-8">
                        <a class="text-accent-brown dark:text-slate-200 text-sm font-medium hover:text-primary transition-colors" href="#fitur">Fitur</a>
                        <a class="text-accent-brown dark:text-slate-200 text-sm font-medium hover:text-primary transition-colors" href="#harga">Harga</a>
                        <a class="text-accent-brown dark:text-slate-200 text-sm font-medium hover:text-primary transition-colors" href="#tentang">Tentang Kami</a>
                    </nav>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-xl h-10 px-5 bg-primary text-white text-sm font-bold transition-transform active:scale-95 shadow-lg shadow-primary/20">
                            Mulai Sekarang
                        </a>
                    </div>
                </div>
            </header>

            {{-- Konten Utama --}}
            <main class="flex-1">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="bg-accent-brown text-background-light py-16 px-6 lg:px-20" id="tentang">
                <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="flex flex-col gap-6 col-span-1 md:col-span-1">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary text-3xl">task_alt</span>
                            <h2 class="text-white text-xl font-bold">Daily Fox</h2>
                        </div>
                        <p class="text-background-light/60 text-sm leading-relaxed">
                            Membantu Anda menata hari dengan senyuman. Aplikasi manajemen tugas terceria di dunia.
                        </p>
                        <div class="flex gap-4">
                            <a class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors" href="#">
                                <span class="material-symbols-outlined text-sm">share</span>
                            </a>
                            <a class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors" href="#">
                                <span class="material-symbols-outlined text-sm">mail</span>
                            </a>
                            <a class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors" href="#">
                                <span class="material-symbols-outlined text-sm">public</span>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6">Navigasi</h4>
                        <ul class="space-y-4 text-sm text-background-light/60">
                            <li><a class="hover:text-primary transition-colors" href="#fitur">Fitur</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#harga">Harga</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Testimoni</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Blog</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6">Bantuan</h4>
                        <ul class="space-y-4 text-sm text-background-light/60">
                            <li><a class="hover:text-primary transition-colors" href="#">Pusat Bantuan</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Hubungi Kami</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Syarat &amp; Ketentuan</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-6">Unduh Aplikasi</h4>
                        <div class="flex flex-col gap-4">
                            <div class="bg-white/5 rounded-lg p-3 flex items-center gap-3 border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <span class="material-symbols-outlined">shop</span>
                                <div>
                                    <p class="text-[10px] uppercase font-bold opacity-50">Tersedia di</p>
                                    <p class="text-sm font-bold">Google Play</p>
                                </div>
                            </div>
                            <div class="bg-white/5 rounded-lg p-3 flex items-center gap-3 border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <span class="material-symbols-outlined">ios</span>
                                <div>
                                    <p class="text-[10px] uppercase font-bold opacity-50">Unduh dari</p>
                                    <p class="text-sm font-bold">App Store</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="max-w-7xl mx-auto border-t border-white/10 mt-16 pt-8 text-center text-sm text-background-light/40">
                    <p>© {{ date('Y') }} Daily Fox Planner. Seluruh hak cipta dilindungi.</p>
                </div>
            </footer>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
