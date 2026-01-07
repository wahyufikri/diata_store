<?php

namespace Database\Seeders;

use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class DetailUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        $kasir = User::where('email', 'kasir@gmail.com')->first();
        $spv   = User::where('email', 'spv@gmail.com')->first();

        DetailUser::updateOrCreate([
            'user_id' => $admin->id,
            'username' => 'admin1',
            'nama_lengkap' => 'Administrator',
            'role' => 'admin',
            'jenis_kelamin' => 'Laki-laki',
            'no_telp' => '081234567890',
            'alamat' => 'Alamat Admin',
        ]);

        DetailUser::updateOrCreate([
            'user_id' => $kasir->id,
            'username' => 'kasir1',
            'nama_lengkap' => 'Kasir',
            'role' => 'kasir',
            'jenis_kelamin' => 'Perempuan',
            'no_telp' => '081234567891',
            'alamat' => 'Alamat Kasir',
        ]);

        DetailUser::updateOrCreate([
            'user_id' => $spv->id,
            'username' => 'spv1',
            'nama_lengkap' => 'Supervisor',
            'role' => 'spv',
            'jenis_kelamin' => 'Laki-laki',
            'no_telp' => '081234567892',
            'alamat' => 'Alamat SPV',
        ]);
    }
}
