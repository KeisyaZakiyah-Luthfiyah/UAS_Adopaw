<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HewanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Hewan::with('kategori')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_hewan', 'like', '%' . $search . '%')
                  ->orWhere('ras', 'like', '%' . $search . '%');
            });
        }

        // Pagination maksimal 5 hewan per halaman
        $hewan = $query->paginate(5)->withQueryString();

        return view('admin.data-hewan', compact('hewan', 'search'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $hewan = new Hewan();

        return view('admin.hewan.create', compact('kategori', 'hewan'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Sinkronkan stok dengan status adopsi
        $data['stok'] = $data['status_adopsi'] === 'Tersedia' ? 1 : 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        Hewan::create($data);

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id'   => 'required|exists:kategori,id',
            'nama_hewan'    => 'required|string|max:120',
            'ras'           => 'required|string|max:100',
            'umur'          => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'status_vaksin' => 'required|in:Sudah Vaksin,Belum Vaksin',
            'status_adopsi' => 'required|in:Tersedia,Proses Adopsi,Sudah Diadopsi',
            'deskripsi'     => 'nullable|string|max:1000',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'image'    => ':attribute harus berupa file gambar.',
        ], [
            'kategori_id'   => 'Kategori',
            'nama_hewan'    => 'Nama hewan',
            'ras'           => 'Ras',
            'umur'          => 'Umur',
            'jenis_kelamin' => 'Jenis kelamin',
            'status_vaksin' => 'Status vaksin',
            'status_adopsi' => 'Status adopsi',
            'foto'          => 'Foto hewan',
        ]);
    }

    public function show(Hewan $hewan)
    {
        return view('admin.hewan.show', compact('hewan'));
    }

    public function edit(Hewan $hewan)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.hewan.edit', compact('hewan', 'kategori'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $data = $this->validasi($request);
        $data['stok'] = $data['status_adopsi'] === 'Tersedia' ? 1 : 0;

        if ($request->hasFile('foto')) {
            if ($hewan->foto && ! Str::startsWith($hewan->foto, ['http://', 'https://'])) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        } else {
            unset($data['foto']);
        }

        $hewan->update($data);

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        if ($hewan->foto && ! Str::startsWith($hewan->foto, ['http://', 'https://'])) {
            Storage::disk('public')->delete($hewan->foto);
        }

        $hewan->delete();

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan "' . $hewan->nama_hewan . '" berhasil dihapus.');
    }
}
