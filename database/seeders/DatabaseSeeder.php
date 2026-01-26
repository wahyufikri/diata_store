<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Satuan;
use App\Models\KategoriBarang;
use App\Models\KtgPembayaran;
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

        Satuan::factory()->createMany([
            ['nama_satuan'=>'Pcs',
            'keterangan'=>'Satuan dalam bentuk pieces',],
            ['nama_satuan'=>'Box',
            'keterangan'=>'Satuan dalam bentuk box',],
            ['nama_satuan'=>'Kg',
            'keterangan'=>'Satuan dalam bentuk kilogram',],
            ['nama_satuan'=>'Liter',
            'keterangan'=>'Satuan dalam bentuk liter',],
        ]);

        KtgPembayaran::factory()->createMany([
            ['nama_pembayaran'=>'Cash / Tunai',],
            ['nama_pembayaran'=>'Kredit',],
        ]);

        $this->call([
            TamuSalesSeeder::class,
            PengembanganUsahaSeeder::class,
            DataMemberSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            DetailUserSeeder::class,
            SupplierSeeder::class,

        ]);
    }
}
