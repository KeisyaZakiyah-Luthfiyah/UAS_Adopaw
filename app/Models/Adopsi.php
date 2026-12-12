<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adopsi extends Model
{
    protected $table = 'adopsi';

    protected $fillable = [
        'user_id',
        'hewan_id',
        'nama_pengaju',
        'no_hp',
        'alamat',
        'alasan_adopsi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class);
    }
}
