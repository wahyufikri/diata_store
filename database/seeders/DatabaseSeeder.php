<?php

namespace Database\Seeders;

use App\Models\KategoriBarang;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'username' => 'Test User',
            'email' => 'test@example.com',
        ]);

        KategoriBarang::factory()->createMany([
            ["kode_kategori_barang"=>"001",
            "nama_kategori_barang"=>"Makanan",],
            ["kode_kategori_barang"=>"002",
            "nama_kategori_barang"=>"Minuman",],
            ["kode_kategori_barang"=>"003",
            "nama_kategori_barang"=>"Rokok",],
            ["kode_kategori_barang"=>"004",
            "nama_kategori_barang"=>"Kosmetik",],
        ]);
        //pakai ini untuk buat Kategori barang banyak2
        // KategoriBarang::factory(50)->create();
    }
}
