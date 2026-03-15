<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $tasks         = Task::milikSaya()->orderBy('tanggal')->orderBy('waktu')->get();
        $totalSelesai  = Task::milikSaya()->sudahSelesai()->count();
        $totalBerjalan = Task::milikSaya()->belumSelesai()->count();
        $totalTugas    = Task::milikSaya()->count();

        $tugasHariIni        = Task::milikSaya()->whereDate('tanggal', today())->count();
        $tugasSelesaiHariIni = Task::milikSaya()->sudahSelesai()->whereDate('tanggal', today())->count();
        $progres = $tugasHariIni > 0
            ? round(($tugasSelesaiHariIni / $tugasHariIni) * 100)
            : 0;

        return view('dashboard', compact(
            'tasks',
            'totalSelesai',
            'totalBerjalan',
            'totalTugas',
            'progres',
            'tugasHariIni',
            'tugasSelesaiHariIni'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tugas' => ['required', 'string', 'max:255'],
            'tanggal'    => ['required', 'date'],
            'waktu'      => ['nullable', 'date_format:H:i'],
            'kategori'   => ['required', 'in:Penting,Kerja,Pribadi,Rutin'],
            'tipe'       => ['required', 'in:tugas,pengingat'],
        ], [
            'nama_tugas.required' => 'Nama tugas wajib diisi.',
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'kategori.required'   => 'Kategori wajib dipilih.',
        ]);

        Task::create([
            'user_id'    => Auth::id(),
            'nama_tugas' => $request->nama_tugas,
            'tanggal'    => $request->tanggal,
            'waktu'      => $request->waktu,
            'kategori'   => $request->kategori,
            'tipe'       => $request->tipe,
            'selesai'    => false,
        ]);

        // Kalau tipe pengingat, redirect ke halaman pengingat
        if ($request->tipe === 'pengingat') {
            return redirect()->route('pengingat')->with('success', 'Pengingat berhasil ditambahkan!');
        }

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function toggle(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->update(['selesai' => !$task->selesai]);

        // Kalau pengingat, redirect ke pengingat
        if ($task->tipe === 'pengingat') {
            return redirect()->route('pengingat');
        }

        return redirect()->route('dashboard');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $tipe = $task->tipe;
        $task->delete();

        if ($tipe === 'pengingat') {
            return redirect()->route('pengingat')->with('success', 'Pengingat berhasil dihapus.');
        }

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil dihapus.');
    }
}
