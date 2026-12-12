<?php

namespace App\Http\Controllers;

use App\Models\Adopsi;
use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdopsiUserController extends Controller
{
    public function create(Hewan $hewan)
    {
        if ($hewan->status_adopsi !== 'Tersedia' || $hewan->stok < 1) {
            return redirect()->route('user.katalog-hewan')
                ->with('error', 'Maaf, ' . $hewan->nama_hewan . ' saat ini berstatus ' . $hewan->status_adopsi . '.');
        }

        $user = Auth::user();

        return view('user.adopsi.create', compact('hewan', 'user'));
    }

    public function store(Request $request, Hewan $hewan)
    {
        if ($hewan->status_adopsi !== 'Tersedia' || $hewan->stok < 1) {
            return redirect()->route('user.katalog-hewan')
                ->with('error', 'Maaf, ' . $hewan->nama_hewan . ' saat ini berstatus ' . $hewan->status_adopsi . '.');
        }

        $data = $request->validate([
            'nama_pengaju'  => 'required|string|max:120',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string|max:500',
            'alasan_adopsi' => 'required|string|max:1000',
        ], [
            'required' => ':attribute wajib diisi.',
        ], [
            'nama_pengaju'  => 'Nama lengkap',
            'no_hp'         => 'Nomor HP',
            'alamat'        => 'Alamat',
            'alasan_adopsi' => 'Alasan adopsi',
        ]);

        Adopsi::create([
            'user_id'       => Auth::id(),
            'hewan_id'      => $hewan->id,
            'nama_pengaju'  => $data['nama_pengaju'],
            'no_hp'         => $data['no_hp'],
            'alamat'        => $data['alamat'],
            'alasan_adopsi' => $data['alasan_adopsi'],
            'status'        => 'Menunggu',
        ]);

        // Kurangi stok (1 -> 0) dan ubah status menjadi "Proses Adopsi"
        $hewan->stok = $hewan->stok - 1;
        $hewan->status_adopsi = 'Proses Adopsi';
        $hewan->save();

        return redirect()->route('user.adopsi.riwayat')
            ->with('success', 'Pengajuan adopsi untuk ' . $hewan->nama_hewan . ' berhasil dikirim! Status hewan kini: Proses Adopsi.');
    }

    public function riwayat()
    {
        $adopsi = Adopsi::with('hewan.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.adopsi.riwayat', compact('adopsi'));
    }
}
