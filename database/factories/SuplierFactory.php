<?php

namespace Database\Factories;

use App\Models\Suplier;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuplierFactory extends Factory
{
    protected $model = Suplier::class;

    public function definition(): array
    {
        return [
            'nama_supplier'   => 'PT ' . $this->faker->company,
            'nama_sales'      => $this->faker->name,
            'notelp_sales'    => $this->faker->numerify('08##########'),
            'alamat'          => $this->faker->address,
            'notelp_supplier' => $this->faker->numerify('08##########'),
            'noizin_pt'       => 'SIUP-' . strtoupper($this->faker->bothify('???-#####')),
            'npwp'            => $this->faker->numerify('##.###.###.#-###.###'),
        ];
    }
}
