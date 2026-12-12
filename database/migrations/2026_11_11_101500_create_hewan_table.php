<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                  ->constrained('kategori')
                  ->cascadeOnDelete();
            $table->string('nama_hewan', 120);
            $table->string('ras', 100);
            $table->string('umur', 50);
            $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
            $table->enum('status_vaksin', ['Sudah Vaksin', 'Belum Vaksin'])->default('Sudah Vaksin');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('stok')->default(1); // 1 = tersedia, 0 = tidak tersedia
            $table->enum('status_adopsi', ['Tersedia', 'Proses Adopsi', 'Sudah Diadopsi'])->default('Tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewan');
    }
};
