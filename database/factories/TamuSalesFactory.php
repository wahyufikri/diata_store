<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use function Illuminate\Support\years;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TamuSales>
 */
class TamuSalesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_sales'       => fake()->name(),
            'perusahaan' => fake()->company(),
            'produk' => fake()->randomElement([
                'Makanan',
                'Minuman',
                'Sembako',
                'Snack',
                'Lainnya',
            ]),
            'no_hp'      => fake()->numerify('8##########'),
            'tanggal'    => fake()->date(),
        ];
    }
}
