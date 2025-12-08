<?php

namespace Database\Seeders;

use App\Models\PengembanganUsaha;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengembanganUsahaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        PengembanganUsaha::factory()->count(5)->create();
    }
}
