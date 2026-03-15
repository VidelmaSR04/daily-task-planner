<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class PengingatController extends Controller
{
    public function index()
    {
        // Mendesak: pengingat hari ini atau sudah lewat yang belum selesai
        $mendesak = Task::milikSaya()
            ->pengingat()
            ->belumSelesai()
            ->whereDate('tanggal', '<=', today())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        // Mendatang: pengingat setelah hari ini yang belum selesai
        $mendatang = Task::milikSaya()
            ->pengingat()
            ->belumSelesai()
            ->whereDate('tanggal', '>', today())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        // Selesai: semua pengingat yang sudah selesai
        $selesai = Task::milikSaya()
            ->pengingat()
            ->sudahSelesai()
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pengingat', compact('mendesak', 'mendatang', 'selesai'));
    }

    public function toggle(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->update(['selesai' => !$task->selesai]);
        return redirect()->route('pengingat');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->delete();
        return redirect()->route('pengingat')->with('success', 'Pengingat berhasil dihapus.');
    }
}
