<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\Hewan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHewan     = Hewan::count();
        $hewanTersedia  = Hewan::where('status_adopsi', 'Tersedia')->count();
        $prosesAdopsi   = Hewan::where('status_adopsi', 'Proses Adopsi')->count();
        $sudahDiadopsi  = Hewan::where('status_adopsi', 'Sudah Diadopsi')->count();
        $totalPengajuan = Adopsi::count();

        return view('admin.dashboard', compact(
            'totalHewan',
            'hewanTersedia',
            'prosesAdopsi',
            'sudahDiadopsi',
            'totalPengajuan'
        ));
    }
}
