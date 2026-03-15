<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Catatan;

class CatatanController extends Controller
{
    public function index()
    {
        $filter  = request('filter');

        $query = Catatan::milikSaya()
            ->orderByDesc('pinned')
            ->orderByDesc('updated_at');

        if ($filter && $filter !== 'Semua') {
            $query->where('kategori', $filter);
        }

        $catatan = $query->get();

        return view('catatan', compact('catatan', 'filter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => ['required', 'string', 'max:255'],
            'isi'      => ['nullable', 'string'],
            'kategori' => ['required', 'in:Pribadi,Pekerjaan,Ide Proyek,Draf Blog'],
        ], [
            'judul.required'    => 'Judul catatan wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
        ]);

        Catatan::create([
            'user_id'  => Auth::id(),
            'judul'    => $request->judul,
            'isi'      => $request->isi,
            'kategori' => $request->kategori,
            'pinned'   => false,
        ]);

        return redirect()->route('catatan')->with('success', 'Catatan berhasil ditambahkan!');
    }

    public function togglePin(Catatan $catatan)
    {
        abort_if($catatan->user_id !== Auth::id(), 403);
        $catatan->update(['pinned' => !$catatan->pinned]);
        return redirect()->route('catatan');
    }

    public function destroy(Catatan $catatan)
    {
        abort_if($catatan->user_id !== Auth::id(), 403);
        $catatan->delete();
        return redirect()->route('catatan')->with('success', 'Catatan berhasil dihapus.');
    }
}
