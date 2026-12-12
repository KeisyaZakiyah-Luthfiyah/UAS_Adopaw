<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        $kucing  = Kategori::where('nama_kategori', 'Kucing')->first();
        $anjing  = Kategori::where('nama_kategori', 'Anjing')->first();
        $kelinci = Kategori::where('nama_kategori', 'Kelinci')->first();
        $burung  = Kategori::where('nama_kategori', 'Burung')->first();

        Hewan::create([
            'kategori_id'   => $kucing->id,
            'nama_hewan'    => 'Mochi',
            'ras'           => 'Persia Medium',
            'umur'          => '8 Bulan',
            'jenis_kelamin' => 'Betina',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kucing jinak, sehat, dan terbiasa menggunakan litter box.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $anjing->id,
            'nama_hewan'    => 'Milo',
            'ras'           => 'Golden Retriever',
            'umur'          => '1 Tahun',
            'jenis_kelamin' => 'Jantan',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Anjing aktif, ramah, dan sudah vaksin lengkap.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $kelinci->id,
            'nama_hewan'    => 'Snowball',
            'ras'           => 'Holland Lop',
            'umur'          => '5 Bulan',
            'jenis_kelamin' => 'Betina',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kelinci jinak, suka sayuran segar, dan mudah dirawat.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $kucing->id,
            'nama_hewan'    => 'Luna',
            'ras'           => 'British Shorthair',
            'umur'          => '1 Tahun',
            'jenis_kelamin' => 'Betina',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kucing tenang berbulu abu-abu.',
            'stok'          => 0,
            'status_adopsi' => 'Sudah Diadopsi',
            'foto'          => 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $anjing->id,
            'nama_hewan'    => 'Bruno',
            'ras'           => 'Corgi',
            'umur'          => '9 Bulan',
            'jenis_kelamin' => 'Jantan',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Anjing pintar dan senang diajak jalan pagi.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'https://images.unsplash.com/photo-1519098901909-b1553a1190af?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $burung->id,
            'nama_hewan'    => 'Ciko',
            'ras'           => 'Cockatiel',
            'umur'          => '7 Bulan',
            'jenis_kelamin' => 'Jantan',
            'status_vaksin' => 'Belum Vaksin',
            'deskripsi'     => 'Burung jinak dan senang bersiul di pagi hari.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=600&q=80',
        ]);

        Hewan::create([
            'kategori_id'   => $kucing->id,
            'nama_hewan'    => 'Oreo',
            'ras'           => 'Domestik',
            'umur'          => '6 Bulan',
            'jenis_kelamin' => 'Jantan',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kucing hitam putih yang ceria dan sedang dalam proses verifikasi adopsi.',
            'stok'          => 0,
            'status_adopsi' => 'Proses Adopsi',
            'foto'          => 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce?auto=format&fit=crop&w=600&q=80',
        ]);
    }
}
