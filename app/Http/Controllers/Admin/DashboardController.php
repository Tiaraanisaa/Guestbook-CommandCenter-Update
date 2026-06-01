<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tamu;

class DashboardController extends Controller
{
    public function index()
{
    $tamus = Tamu::latest()->get();

    $total = Tamu::count();
    $today = Tamu::whereDate('tanggal', today())->count();

    $divisiA = Tamu::where('divisi', 'Sekretariat')->count();
    $divisiB = Tamu::where('divisi', 'APTIKA')->count();
    $divisiC = Tamu::where('divisi', 'IKP')->count();

    $grafik = Tamu::selectRaw('divisi, COUNT(*) as total')
    ->groupBy('divisi')
    ->pluck('total', 'divisi');

    return view('admin.dashboard', compact(
        'tamus',
        'total',
        'today',
        'divisiA',
        'divisiB',
        'divisiC',
        'grafik'
    ));
}
}
