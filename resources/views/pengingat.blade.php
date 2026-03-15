@extends('layouts.dashboard')

@section('title', 'Daily Fox - Pengingat & Deadline')
@section('page-title', 'Pengingat & Deadline')

@section('content')

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-600 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div>
        <h2 class="text-4xl font-black tracking-tight mb-2">Pengingat &amp; Deadline</h2>
        <p class="text-slate-600 dark:text-slate-400 text-lg">Pantau tugas mendesak dan batas waktu yang akan datang agar tetap on-track.</p>
    </div>

    {{-- Tabs --}}
    <div class="flex border-b border-slate-200 dark:border-slate-800 overflow-x-auto">
        <a href="{{ route('pengingat') }}" class="px-6 py-4 text-sm font-bold {{ !request('tab') ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-primary border-b-2 border-transparent' }} transition-colors">Semua</a>
        <a href="{{ route('pengingat', ['tab' => 'mendesak']) }}" class="px-6 py-4 text-sm font-bold {{ request('tab') == 'mendesak' ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-primary border-b-2 border-transparent' }} transition-colors">Mendesak</a>
        <a href="{{ route('pengingat', ['tab' => 'mendatang']) }}" class="px-6 py-4 text-sm font-bold {{ request('tab') == 'mendatang' ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-primary border-b-2 border-transparent' }} transition-colors">Mendatang</a>
        <a href="{{ route('pengingat', ['tab' => 'selesai']) }}" class="px-6 py-4 text-sm font-bold {{ request('tab') == 'selesai' ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-primary border-b-2 border-transparent' }} transition-colors">Selesai</a>
    </div>

    {{-- Content --}}
    <div class="space-y-8">

        {{-- Mendesak --}}
        @if (!request('tab') || request('tab') == 'mendesak')
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-500">priority_high</span>
                    Mendesak (Deadline Segera)
                </h3>
                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full uppercase tracking-wider">{{ $mendesak->count() }} Tugas</span>
            </div>
            <div class="grid gap-4">
                @forelse ($mendesak as $task)
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary/10 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-primary">alarm</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">{{ $task->nama_tugas }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" style="background-color: #FFB5B5; color: #7a1a1a;">{{ $task->kategori }}</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">schedule</span>
                                    {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                    @if($task->waktu) • {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        {{-- Tandai Selesai --}}
                        <form method="POST" action="{{ route('pengingat.toggle', $task) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="p-2 hover:bg-green-100 rounded-full transition-colors text-slate-400 hover:text-green-600" title="Tandai Selesai">
                                <span class="material-symbols-outlined">check_circle</span>
                            </button>
                        </form>
                        {{-- Hapus --}}
                        <form method="POST" action="{{ route('pengingat.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 hover:bg-red-100 rounded-full transition-colors text-slate-400 hover:text-red-500" title="Hapus">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </form>
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                    <span class="material-symbols-outlined text-5xl mb-3">check_circle</span>
                    <p class="font-bold">Tidak ada deadline mendesak</p>
                </div>
                @endforelse
            </div>
        </section>
        @endif

        {{-- Mendatang --}}
        @if (!request('tab') || request('tab') == 'mendatang')
        <section>
            <div class="flex items-center justify-between mb-4 mt-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-500">event</span>
                    Mendatang
                </h3>
                <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider">{{ $mendatang->count() }} Tugas</span>
            </div>
            <div class="grid gap-4 opacity-75">
                @forelse ($mendatang as $task)
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="bg-slate-100 dark:bg-slate-800 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-slate-500">event</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold">{{ $task->nama_tugas }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px] font-bold uppercase">{{ $task->kategori }}</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">calendar_today</span>
                                    {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                    @if($task->waktu) • {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('pengingat.toggle', $task) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="p-2 hover:bg-green-100 rounded-full transition-colors text-slate-400 hover:text-green-600" title="Tandai Selesai">
                                <span class="material-symbols-outlined">check_circle</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('pengingat.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 hover:bg-red-100 rounded-full transition-colors text-slate-400 hover:text-red-500" title="Hapus">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </form>
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                    <span class="material-symbols-outlined text-5xl mb-3">event_available</span>
                    <p class="font-bold">Tidak ada deadline mendatang</p>
                </div>
                @endforelse
            </div>
        </section>
        @endif

        {{-- Selesai --}}
        @if (request('tab') == 'selesai')
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-500">task_alt</span>
                    Selesai
                </h3>
                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-bold rounded-full uppercase tracking-wider">{{ $selesai->count() }} Tugas</span>
            </div>
            <div class="grid gap-4 opacity-60">
                @forelse ($selesai as $task)
                <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl">
                    <div class="flex items-start gap-4">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <span class="material-symbols-outlined text-green-600">check_circle</span>
                        </div>
                        <div>
                            <h4 class="text-base font-bold line-through">{{ $task->nama_tugas }}</h4>
                            <p class="text-sm text-slate-400">
                                {{ \Carbon\Carbon::parse($task->tanggal)->translatedFormat('d M Y') }}
                                @if($task->waktu) • {{ \Carbon\Carbon::parse($task->waktu)->format('H:i') }} @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('pengingat.toggle', $task) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-400" title="Batalkan">
                                <span class="material-symbols-outlined">undo</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('pengingat.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 hover:bg-red-100 rounded-full transition-colors text-slate-400 hover:text-red-500">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </form>
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                    <span class="material-symbols-outlined text-5xl mb-3">hourglass_empty</span>
                    <p class="font-bold">Belum ada yang selesai</p>
                </div>
                @endforelse
            </div>
        </section>
        @endif

    </div>

    {{-- FAB - Tambah Pengingat → ke dashboard --}}
    <div class="fixed bottom-8 right-8">
        <a href="{{ route('dashboard') }}" class="bg-primary hover:bg-primary/90 text-white flex items-center gap-2 px-6 py-4 rounded-full shadow-lg shadow-primary/30 transition-all active:scale-95">
            <span class="material-symbols-outlined">add</span>
            <span class="font-bold">Tambah Pengingat</span>
        </a>
    </div>

@endsection
