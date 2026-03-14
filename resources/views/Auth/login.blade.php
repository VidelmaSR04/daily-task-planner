@extends('layouts.auth')

@section('title', 'Daily Fox - Masuk')

@section('content')

<div class="w-full max-w-[480px] flex flex-col items-center">

    {{-- Logo Section --}}
    <div class="mb-8 flex flex-col items-center gap-4">
        <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center overflow-hidden">
            <img
                alt="Logo Rubah Kecil"
                class="w-16 h-16 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCy9VwB1-Nx45iARXntITeiXjw6VwiGZrrtdSnhep30utvTCrE74CClE37JE_lVewoJVtK2htBudMvjeFKwy87Qg9ICaiouiQL9W-FPjQhOpx0wDsRMY7TpXaSDhuoUgl1wyrZezHlUrDyAaIxjPeG8VXiEwlJhqZ6JpGyA2Q-wsy3ZtLbLNSwGwOC5KYlOlTiHGBGOC16sipvxARzgJjJ8-uNb6A8NkVK6dWPyDpNnrJH4tSa6fvDibTjJ2OjCwfbVdqrFDvHzP4od"
            />
        </div>
        <div class="text-center">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Daily Fox</h1>
            <p class="text-primary font-medium">Daily Task Planner</p>
        </div>
    </div>

    {{-- Login Card --}}
    <div class="w-full bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-primary/10 p-8">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Selamat Datang</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Masuk untuk mengelola tugas harian Anda</p>
        </div>

        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tampilkan pesan session (misal setelah logout) --}}
        @if (session('status'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-600 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div class="flex flex-col gap-2">
                <label for="email" class="text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">mail</span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        class="w-full pl-10 pr-4 h-12 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-slate-400 @error('email') border-red-400 @enderror"
                    />
                </div>
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <label for="password" class="text-sm font-medium text-slate-700 dark:text-slate-300">Kata Sandi</label>
                    <a class="text-xs text-primary hover:underline" href="#">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Masukkan kata sandi"
                        required
                        class="w-full pl-10 pr-12 h-12 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-slate-400 @error('password') border-red-400 @enderror"
                    />
                    {{-- Toggle show/hide password --}}
                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                    >
                        <span id="toggleIcon" class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-lg transition-colors shadow-lg shadow-primary/20 mt-2"
            >
                Masuk ke Akun
            </button>
        </form>

        {{-- Divider --}}
        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200 dark:border-slate-700"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white dark:bg-slate-800 px-2 text-slate-500">Atau masuk dengan</span>
            </div>
        </div>

        {{-- Google Login --}}
        <button
            type="button"
            class="w-full flex items-center justify-center gap-3 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 py-3 rounded-lg text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors"
        >
            <img
                alt="Google Logo"
                class="w-5 h-5"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCEfRYDbGsuEG3GBsBlA4um2SlVsFXnVv1cWiEHtoTsfoCrbW7HUQMZl0EhMp3ZDAHSmt82r1nn9w4ZgfK6Ycp4KEYR5f8dQ-TWKhm6Wp6NrOdqD9mugAdUWZgtzzhfAqAHFbIrkHhonXuHM0rCdIL4LfgUmA-O3M0LuOWT1IaBJr_J1HSkgbY54NjXHnLDbR4v8XdeauZ58yUPsU8k4-JAC2-OAgkCZufzJcDc8781UTLJ8aqVIe_ojBZb6Z-CNwhiD_SW8Kydo7nH"
            />
            Google
        </button>
    </div>

    {{-- Link ke Register --}}
    <p class="mt-8 text-slate-600 dark:text-slate-400">
        Belum punya akun?
        <a class="text-primary font-bold hover:underline" href="{{ route('register') }}">Daftar sekarang</a>
    </p>

</div>

@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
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
