<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\Hewan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHewan = Hewan::count();
        $hewanTersedia = Hewan::where('status_adopsi', 'Tersedia')->count();
        $totalPengajuan = Adopsi::where('status', 'Menunggu')->count();
        $sudahDiadopsi = Adopsi::where('status', 'Disetujui')->count();

        return view('admin.dashboard', compact(
            'totalHewan',
            'hewanTersedia',
            'totalPengajuan',
            'sudahDiadopsi'
        ));
    }
}
