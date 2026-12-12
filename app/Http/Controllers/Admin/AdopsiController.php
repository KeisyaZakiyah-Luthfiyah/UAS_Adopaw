<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use Illuminate\Http\Request;

class AdopsiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Adopsi::with(['user', 'hewan.kategori'])->latest();

        if ($search) {
            $query->where('nama_pengaju', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
        }

        $adopsi = $query->get();

        return view('admin.adopsi.index', compact('adopsi', 'search'));
    }

    public function updateStatus(Request $request, Adopsi $adopsi)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Ditolak,Selesai',
        ]);

        $statusBaru = $request->status;

        // Sinkronkan status hewan & stok berdasarkan keputusan admin
        if ($adopsi->hewan) {
            if ($statusBaru === 'Ditolak') {
                $adopsi->hewan->stok = 1;
                $adopsi->hewan->status_adopsi = 'Tersedia';
            } elseif ($statusBaru === 'Disetujui' || $statusBaru === 'Selesai') {
                $adopsi->hewan->stok = 0;
                $adopsi->hewan->status_adopsi = 'Sudah Diadopsi';
            } else {
                // Menunggu
                $adopsi->hewan->stok = 0;
                $adopsi->hewan->status_adopsi = 'Proses Adopsi';
            }
            $adopsi->hewan->save();
        }

        $adopsi->status = $statusBaru;
        $adopsi->save();

        return back()->with('success', 'Status pengajuan berhasil diubah menjadi ' . $statusBaru . '.');
    }
}
