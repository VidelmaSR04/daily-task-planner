@extends('layouts.dashboard')

@section('title', 'Daily Fox - Catatan')
@section('page-title', 'Catatan Saya')

@section('content')

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-600 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black tracking-tight mb-2">Papan Ide &amp; Catatan</h1>
            <p class="text-slate-500 max-w-xl">Simpan draf artikel, ide proyek, belanja bulanan, dan detail tugas penting Anda secara terorganisir.</p>
        </div>
        <button
            onclick="document.getElementById('modalCatatan').classList.remove('hidden')"
            class="flex items-center gap-2 px-6 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:-translate-y-0.5 transition-transform active:translate-y-0">
            <span class="material-symbols-outlined">add</span>
            Tambah Catatan Baru
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex gap-3 overflow-x-auto pb-2">
        <a href="{{ route('catatan') }}" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap {{ !$filter || $filter == 'Semua' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }} transition-colors">Semua</a>
        <a href="{{ route('catatan', ['filter' => 'Pekerjaan']) }}" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap {{ $filter == 'Pekerjaan' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }} transition-colors">Pekerjaan</a>
        <a href="{{ route('catatan', ['filter' => 'Pribadi']) }}" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap {{ $filter == 'Pribadi' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }} transition-colors">Pribadi</a>
        <a href="{{ route('catatan', ['filter' => 'Ide Proyek']) }}" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap {{ $filter == 'Ide Proyek' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }} transition-colors">Ide Proyek</a>
        <a href="{{ route('catatan', ['filter' => 'Draf Blog']) }}" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap {{ $filter == 'Draf Blog' ? 'bg-primary text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }} transition-colors">Draf Blog</a>
    </div>

    {{-- Notes Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        @forelse ($catatan as $note)
            @php $warna = \App\Models\Catatan::warna($note->kategori); @endphp
            <div class="p-6 rounded-xl shadow-sm border flex flex-col min-h-[220px] relative group overflow-hidden {{ $warna['border'] }}"
                 style="background-color: {{ $warna['bg'] }}">
                <div class="flex items-start justify-between mb-4">
                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $warna['badge'] }}">
                        {{ $note->kategori }}
                    </span>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1">
                        {{-- Pin --}}
                        <form method="POST" action="{{ route('catatan.pin', $note) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-slate-500 hover:text-primary" title="{{ $note->pinned ? 'Lepas Pin' : 'Pin' }}">
                                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' {{ $note->pinned ? 1 : 0 }}">push_pin</span>
                            </button>
                        </form>
                        {{-- Hapus --}}
                        <form method="POST" action="{{ route('catatan.destroy', $note) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-600 hover:text-red-500">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white mb-2 leading-tight">{{ $note->judul }}</h3>
                <p class="text-slate-700 dark:text-slate-300 text-sm flex-1 leading-relaxed">{{ $note->isi }}</p>
                <div class="mt-4 pt-4 border-t {{ $warna['divider'] }} flex items-center justify-between">
                    <span class="text-[11px] text-slate-500 font-medium italic">
                        Diperbarui: {{ $note->updated_at->diffForHumans() }}
                    </span>
                    @if($note->pinned)
                        <span class="material-symbols-outlined text-slate-400 text-lg" style="font-variation-settings: 'FILL' 1">push_pin</span>
                    @endif
                </div>
            </div>
        @empty
            {{-- Empty State --}}
            <div class="col-span-4 flex flex-col items-center justify-center py-20 text-slate-400">
                <span class="material-symbols-outlined text-6xl mb-4">edit_note</span>
                <p class="font-bold text-lg">Belum ada catatan</p>
                <p class="text-sm">Tambahkan catatan pertamamu sekarang!</p>
            </div>
        @endforelse

        {{-- Tambah Catatan Baru Card --}}
        <div
            onclick="document.getElementById('modalCatatan').classList.remove('hidden')"
            class="border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-xl flex flex-col items-center justify-center p-6 min-h-[220px] hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all cursor-pointer group">
            <div class="bg-slate-200 dark:bg-slate-700 p-3 rounded-full mb-3 group-hover:bg-primary/20 group-hover:text-primary transition-all">
                <span class="material-symbols-outlined text-3xl">add</span>
            </div>
            <p class="font-bold text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300">Catatan Baru</p>
        </div>

    </div>

    {{-- Modal Tambah Catatan --}}
    <div id="modalCatatan" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold">Tambah Catatan Baru</h3>
                <button onclick="document.getElementById('modalCatatan').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('catatan.store') }}" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Judul</label>
                    <input
                        name="judul"
                        value="{{ old('judul') }}"
                        type="text"
                        placeholder="Judul catatan..."
                        required
                        class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Isi Catatan</label>
                    <textarea
                        name="isi"
                        rows="4"
                        placeholder="Tulis catatanmu di sini..."
                        class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none resize-none"
                    >{{ old('isi') }}</textarea>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Kategori</label>
                    <select name="kategori" class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        <option {{ old('kategori') == 'Pribadi'    ? 'selected' : '' }}>Pribadi</option>
                        <option {{ old('kategori') == 'Pekerjaan'  ? 'selected' : '' }}>Pekerjaan</option>
                        <option {{ old('kategori') == 'Ide Proyek' ? 'selected' : '' }}>Ide Proyek</option>
                        <option {{ old('kategori') == 'Draf Blog'  ? 'selected' : '' }}>Draf Blog</option>
                    </select>
                </div>
                <div class="flex gap-3 mt-2">
                    <button type="button" onclick="document.getElementById('modalCatatan').classList.add('hidden')" class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition-all">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/30 hover:bg-primary/90 transition-all">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Buka modal otomatis kalau ada error validasi
    @if ($errors->any())
        document.getElementById('modalCatatan').classList.remove('hidden');
    @endif
</script>
@endpush
