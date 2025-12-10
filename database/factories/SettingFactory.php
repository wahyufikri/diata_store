<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_toko' => fake()->randomElement([
                'Warung Bu Siti',
                'Warung Pak Budi',
                'Toko Sumber Rezeki',
                'Toko Murah Meriah',
                'Warung Berkah Jaya',
                'Toko Harum Manis',
                'Warung Mina Jaya',
                'Toko Berkat Abadi',
                'Warung Pojok Kita',
                'Toko Serba Ada',
            ]),

            'alamat' => 'Jl. ' . fake()->streetName() . ' No. ' . fake()->buildingNumber() . ', '. fake()->randomElement([
                'Jakarta',
                'Bandung',
                'Surabaya',
                'Yogyakarta',
                'Semarang',
                'Depok',
                'Bekasi',
                'Malang',
            ]),
        ];
    }
}
