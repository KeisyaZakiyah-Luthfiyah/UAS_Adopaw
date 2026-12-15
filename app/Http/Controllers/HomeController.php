<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        // Tampilkan semua hewan (Tersedia, Proses Adopsi, Sudah Diadopsi), maks 5 per halaman
        $hewan = Hewan::with('kategori')->latest()->paginate(6);

        return view('user.home', compact('hewan'));
    }

    public function katalogHewan(Request $request)
    {
        $search = $request->query('search');

        $query = Hewan::with('kategori')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_hewan', 'like', '%' . $search . '%')
                  ->orWhere('ras', 'like', '%' . $search . '%')
                  ->orWhere('umur', 'like', '%' . $search . '%')
                  ->orWhere('stok', 'like', '%' . $search . '%')
                  ->orWhere('status_adopsi', 'like', '%' . $search . '%')
                  ->orWhereHas('kategori', function ($kategori) use ($search) {
                    $kategori->where('nama_kategori', 'like', '%' . $search . '%');
                });
            });
        }

        // Pagination maksimal 6 hewan per halaman
        $hewan = $query->paginate(6)->withQueryString();

        return view('user.hewan.katalog', compact('hewan', 'search'));
    }

    public function detailHewan(Hewan $hewan)
    {
        session(['hewan_terakhir' => $hewan->nama_hewan]);

        return view('user.hewan.detail', compact('hewan'));
    }
}
