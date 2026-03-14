@extends('layouts.auth')

@section('title', 'Daily Fox - Daftar Akun Baru')

@section('content')

<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">

        {{-- Header --}}
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/10 px-6 py-4 lg:px-40">
            <div class="flex items-center gap-4 text-primary">
                <div class="size-8 flex items-center justify-center bg-primary/10 rounded-lg">
                    <span class="material-symbols-outlined text-primary">task_alt</span>
                </div>
                <h2 class="text-slate-900 dark:text-slate-100 text-lg font-bold leading-tight tracking-[-0.015em]">Daily Task Planner</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden sm:inline text-sm text-slate-600 dark:text-slate-400">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-xl h-10 px-6 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
                    Masuk
                </a>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex flex-1 items-center justify-center px-4 py-12">
            <div class="flex flex-col max-w-[480px] w-full gap-8">

                {{-- Title --}}
                <div class="flex flex-col gap-2 text-center sm:text-left">
                    <h1 class="text-slate-900 dark:text-slate-100 text-4xl font-black leading-tight tracking-[-0.033em]">Daftar Akun Baru</h1>
                    <p class="text-slate-600 dark:text-slate-400 text-base font-normal leading-normal">Bergabunglah dengan ribuan pengguna lain untuk mengelola tugas harian Anda.</p>
                </div>

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('register.post') }}" class="flex flex-col gap-5">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-slate-900 dark:text-slate-100 text-sm font-bold leading-normal">Nama Lengkap</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap Anda"
                                required
                                autofocus
                                class="form-input flex w-full rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 py-3 pl-12 pr-4 text-slate-900 dark:text-slate-100 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('name') border-red-400 @enderror"
                            />
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-slate-900 dark:text-slate-100 text-sm font-bold leading-normal">Alamat Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">mail</span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                required
                                class="form-input flex w-full rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 py-3 pl-12 pr-4 text-slate-900 dark:text-slate-100 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('email') border-red-400 @enderror"
                            />
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-slate-900 dark:text-slate-100 text-sm font-bold leading-normal">Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                required
                                class="form-input flex w-full rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 py-3 pl-12 pr-12 text-slate-900 dark:text-slate-100 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('password') border-red-400 @enderror"
                            />
                            <button type="button" onclick="togglePassword('password', 'iconPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary transition-colors">
                                <span id="iconPassword" class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="flex flex-col gap-2">
                        <label for="password_confirmation" class="text-slate-900 dark:text-slate-100 text-sm font-bold leading-normal">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock_reset</span>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi Anda"
                                required
                                class="form-input flex w-full rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 py-3 pl-12 pr-12 text-slate-900 dark:text-slate-100 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                            />
                            <button type="button" onclick="togglePassword('password_confirmation', 'iconConfirm')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary transition-colors">
                                <span id="iconConfirm" class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>

                    {{-- Syarat & Ketentuan --}}
                    <div class="flex items-start gap-3 py-2">
                        <input
                            id="terms"
                            name="terms"
                            type="checkbox"
                            required
                            class="mt-1 rounded text-primary focus:ring-primary border-primary/20 cursor-pointer"
                        />
                        <label for="terms" class="text-sm text-slate-600 dark:text-slate-400 leading-normal cursor-pointer">
                            Saya menyetujui <a class="text-primary font-medium hover:underline" href="#">Syarat &amp; Ketentuan</a> serta <a class="text-primary font-medium hover:underline" href="#">Kebijakan Privasi</a> yang berlaku.
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="w-full h-14 bg-primary text-white rounded-xl font-bold text-lg hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all active:scale-[0.98]">
                        Daftar Sekarang
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative flex items-center py-2">
                    <div class="flex-grow border-t border-primary/10"></div>
                    <span class="flex-shrink mx-4 text-slate-400 text-sm">Atau daftar dengan</span>
                    <div class="flex-grow border-t border-primary/10"></div>
                </div>

                {{-- Social Login --}}
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" class="flex items-center justify-center gap-3 h-12 rounded-xl border border-primary/10 bg-white dark:bg-slate-800/50 hover:bg-primary/5 transition-colors">
                        <img alt="Logo Google" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuATY5J3lAIdQHwCcJStlV2QTKtbU3hLjSeoqqcNWMY1HsrPuD70KIngOlBZLTzZwaV2tQPrZbnwyb7BkYSJ2wRQ0qA7XPKHpd4Fl_QdeTsAjDFB_RHRgXofEM38FoBuf2KGLcv_dnuHVPvKUJLe2Nz963zEGHJynRNEENf555J4X8Ala5Vvxm_kjfvUzNMwuMtJdYWB6qOlPuQDjYJbWxTTigRPMZRUMysLIz1JDMT52JqKVaMa98uXqw61uD8xJK0RPq2EeU9h59cl"/>
                        <span class="text-sm font-bold">Google</span>
                    </button>
                    <button type="button" class="flex items-center justify-center gap-3 h-12 rounded-xl border border-primary/10 bg-white dark:bg-slate-800/50 hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined text-blue-600">social_leaderboard</span>
                        <span class="text-sm font-bold">Facebook</span>
                    </button>
                </div>

                {{-- Footer Link --}}
                <p class="text-center text-sm text-slate-600 dark:text-slate-400 mt-4">
                    Sudah punya akun?
                    <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Silakan masuk di sini</a>
                </p>

            </div>
        </main>

        {{-- Footer --}}
        <footer class="px-6 py-8 text-center text-slate-400 text-xs">
            © {{ date('Y') }} Daily Task Planner. Dibuat untuk produktivitas Anda.
        </footer>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endpush
