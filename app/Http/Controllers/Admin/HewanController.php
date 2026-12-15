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
    // MENAMPILKAN DAFTAR HEWAN DAN FITUR PENCARIAN
    public function index(Request $request)
    {
        $search = $request->query('search'); // Mengambil kata kunci yang diketik admin
        $query = Hewan::with('kategori')->latest(); // Mengambil data hewan beserta kategori dan mengurutkannya

        if ($search) { // Mencari hewan berdasarkan beberapa informasi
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

        // Pagination maksimal 5 hewan per halaman
        $hewan = $query->paginate(6)->withQueryString();

        return view('admin.data-hewan', compact('hewan', 'search')); // Mengirim data hewan dan kata pencarian ke halaman admin
    }

    // MENAMPILKAN FORM TAMBAH HEWAN
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get(); // Mengambil daftar kategori untuk pilihan saat menambah hewan
        $hewan = new Hewan();

        return view('admin.hewan.create', compact('kategori', 'hewan'));
    }

    // MENYIMPAN DATA HEWAN BARU
    public function store(Request $request)
    {
        $data = $this->validasi($request); // Memeriksa apakah data yang dimasukkan sudah sesuai aturan
        $data['stok'] = $data['status_adopsi'] === 'Tersedia' ? 1 : 0; // Menyesuaikan stok dengan status adopsi

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        } // Menyimpan foto jika admin mengunggahnya

        Hewan::create($data); // Memasukkan data hewan baru ke database

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    // MEMERIKSA DATA SEBELUM DISIMPAN ATAU DIPERBARUI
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

    // MENAMPILKAN DETAIL HEWAN
    public function show(Hewan $hewan)
    {
        return view('admin.hewan.show', compact('hewan'));
    }

    // MENAMPILKAN FORM EDIT HEWAN
    public function edit(Hewan $hewan)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get(); // Mengambil kategori untuk pilihan saat mengedit data

        return view('admin.hewan.edit', compact('hewan', 'kategori'));
    }

    // MEMPERBARUI DATA HEWAN
    public function update(Request $request, Hewan $hewan)
    {
        $data = $this->validasi($request); // Memeriksa data yang akan diperbarui
        $data['stok'] = $data['status_adopsi'] === 'Tersedia' ? 1 : 0; // Menyesuaikan stok dengan status adopsi

        if ($request->hasFile('foto')) { // Jika ada foto baru yang diunggah
            if ($hewan->foto && ! Str::startsWith($hewan->foto, ['http://', 'https://'])) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public'); // Menyimpan foto baru
        } else {
            unset($data['foto']); // Jika tidak ada foto baru, foto lama tetap digunakan
        }

        $hewan->update($data); // Menyimpan perubahan data hewan

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    // MENGHAPUS DATA HEWAN
    public function destroy(Hewan $hewan)
    {
        if ($hewan->foto && ! Str::startsWith($hewan->foto, ['http://', 'https://'])) { // Menghapus foto dari penyimpanan lokal jika ada
            Storage::disk('public')->delete($hewan->foto);
        }

        $hewan->delete(); // Menghapus data hewan dari database

        return redirect()->route('admin.hewan.index')
            ->with('success', 'Data hewan "' . $hewan->nama_hewan . '" berhasil dihapus.');
    }
}
