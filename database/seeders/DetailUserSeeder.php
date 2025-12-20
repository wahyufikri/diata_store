<?php

namespace Database\Seeders;

use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class DetailUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();

        DetailUser::create([
            'user_id' => $user->id,
            'username' => 'admin1',
            'nama_lengkap' => 'Administrator',
            'role' => 'admin',
            'jenis_kelamin' => 'Laki-laki',
            'no_telp' => '081234567890',
            'alamat' => 'Alamat Admin',
        ]);
    }
}
