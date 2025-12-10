<?php

namespace Database\Factories;

use App\Models\DataMember;
use Illuminate\Database\Eloquent\Factories\Factory;

class DataMemberFactory extends Factory
{
    protected $model = DataMember::class;

    public function definition()
    {
        return [
            'kode_member' => 'MBR-' . $this->faker->unique()->numerify('#####'),
            'nama_lengkap' => $this->faker->name(),
            'no_telp' => $this->faker->numerify('08##########'),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'poin' => $this->faker->numberBetween(0, 500),
            'tanggal_daftar' => $this->faker->date(),
        ];
    }
}
