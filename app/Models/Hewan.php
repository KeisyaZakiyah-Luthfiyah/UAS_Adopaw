<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Hewan extends Model
{
    protected $table = 'hewan';

    protected $fillable = [
        'kategori_id',
        'nama_hewan',
        'ras',
        'umur',
        'jenis_kelamin',
        'status_vaksin',
        'deskripsi',
        'stok',
        'status_adopsi',
        'foto',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function adopsi()
    {
        return $this->hasMany(Adopsi::class);
    }

    public function getFotoUrlAttribute(): string
    {
        if (! $this->foto) {
            return 'https://placehold.co/500x350?text=' . urlencode($this->nama_hewan ?? 'Adopaw');
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        if (Str::startsWith($this->foto, 'img/')) {
            return asset($this->foto);
        }

        return asset('storage/' . $this->foto);
    }
}
