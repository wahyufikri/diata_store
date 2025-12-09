<?php

namespace Database\Seeders;

use App\Models\TamuSales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TamuSalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        TamuSales::factory()->count(5)->create();
    }
}
