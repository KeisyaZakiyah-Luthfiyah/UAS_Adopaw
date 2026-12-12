# Adopaw — Versi Sederhana (Laravel 12 + Bootstrap 5 Polos)

Versi ini disederhanakan agar kodenya mudah dibaca dan dijelaskan saat presentasi UAS:
- **Tanpa keranjang**: pengunjung klik **Ajukan Adopsi** langsung masuk ke formulir pengajuan adopsi.
- **Setiap hewan 1 ekor (`stok = 1`)**: begitu diajukan adopsi, stok langsung berkurang menjadi `0` (status berubah menjadi **Sudah Diadopsi**) dan terlihat di halaman Admin.
- **Tampilan Bootstrap 5 standar polos** (tanpa custom CSS rumit).

## Cara Update Proyek Anda
1. Hapus file lama yang tidak dipakai lagi dari proyek sebelumnya:
   - `app/Http/Controllers/KeranjangController.php`
   - `app/Models/DetailAdopsi.php`
   - `database/migrations/2026_12_01_100500_create_detail_adopsi_table.php`
   - `database/factories/HewanFactory.php`
   - `resources/views/user/keranjang/`
   - `resources/views/user/checkout/`
   - `resources/views/layout/sidebar-admin.blade.php`
2. Salin folder `app/`, `bootstrap/`, `database/`, `resources/`, dan `routes/` dari ZIP ini ke proyek Laravel Anda.
3. Jalankan di terminal:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

## Akun Bawaan
- **Admin**: `admin@adopaw.test` / `password`
- **Pengunjung**: `user@adopaw.test` / `password`
