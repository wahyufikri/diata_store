<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KategoriBarang>
 */
class KategoriBarangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // "kode_kategori_barang" => fake()->unique()->regexify('[A-Z]{3}[0-9]{5}'),  //tidak dipakai karena sudah diatur isi otomatis mada model
            
            "nama_kategori_barang" => fake()->words(2, true),
            "keterangan" => fake()->optional()->sentence(3),
        ];
    }
}
