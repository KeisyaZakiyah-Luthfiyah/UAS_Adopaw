<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Adopaw',
            'email'    => 'admin@adopaw.test',
            'password' => 'password',
            'role'     => 'admin',
            'no_hp'    => '081234567890',
            'alamat'   => 'Jl. Adopaw No. 10, Purwakarta',
        ]);

        User::create([
            'name'     => 'Keisya Zakiyah',
            'email'    => 'user@adopaw.test',
            'password' => 'password',
            'role'     => 'user',
            'no_hp'    => '085712345678',
            'alamat'   => 'Jl. Veteran No. 25, Purwakarta',
        ]);
    }
}
