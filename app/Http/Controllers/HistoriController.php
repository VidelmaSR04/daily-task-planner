<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class HistoriController extends Controller
{
    public function index()
    {
        // Ambil semua tugas yang sudah selesai milik user, kelompokkan per tanggal
        $historiTasks = Task::milikSaya()
            ->sudahSelesai()
            ->orderByDesc('tanggal')
            ->orderByDesc('updated_at')
            ->get()
            ->groupBy(function ($task) {
                return \Carbon\Carbon::parse($task->tanggal)->format('Y-m-d');
            });

        // Stats dari DB
        $totalSelesai  = Task::milikSaya()->sudahSelesai()->count();
        $totalHari     = Task::milikSaya()->sudahSelesai()
            ->selectRaw('DATE(tanggal) as tgl')
            ->groupBy('tgl')
            ->get()->count();
        $rataHarian    = $totalHari > 0 ? round($totalSelesai / $totalHari) : 0;

        // Efisiensi: persentase tugas selesai dari total
        $totalSemua    = Task::milikSaya()->count();
        $efisiensi     = $totalSemua > 0 ? round(($totalSelesai / $totalSemua) * 100) : 0;

        return view('histori', compact(
            'historiTasks',
            'totalSelesai',
            'rataHarian',
            'efisiensi'
        ));
    }
}
