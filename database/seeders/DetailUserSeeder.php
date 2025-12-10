<?php

namespace Database\Seeders;

use App\Models\DetailUsers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DetailUsers::factory()->count(15)->create();
    }
}
