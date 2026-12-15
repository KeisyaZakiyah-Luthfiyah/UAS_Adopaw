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
            'nama_hewan'    => 'Mocoow',
            'ras'           => 'Persia Medium',
            'umur'          => '8 Bulan',
            'jenis_kelamin' => 'Betina',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kucing jinak, sehat, dan terbiasa menggunakan litter box.',
            'stok'          => 1,
            'status_adopsi' => 'Tersedia',
            'foto'          => 'img/kucing3.jpg',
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
            'foto'          => 'img/anjing2.jpg',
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
            'foto'          => 'img/kelinci1.jpg',
        ]);

        Hewan::create([
            'kategori_id'   => $kucing->id,
            'nama_hewan'    => 'Luna',
            'ras'           => 'British Shorthair',
            'umur'          => '1 Tahun',
            'jenis_kelamin' => 'Betina',
            'status_vaksin' => 'Sudah Vaksin',
            'deskripsi'     => 'Kucing tenang berbulu orange.',
            'stok'          => 0,
            'status_adopsi' => 'Sudah Diadopsi',
            'foto'          => 'img/kucing2.jpg',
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
            'foto'          => 'img/anjing1.jpg',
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
            'foto'          => 'img/burung1.jpg',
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
            'foto'          => 'img/kucing1.jpg',
        ]);
    }
}
