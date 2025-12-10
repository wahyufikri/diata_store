<?php

namespace Database\Seeders;

use App\Models\DataMember;
use Illuminate\Database\Seeder;

class DataMemberSeeder extends Seeder
{
    public function run()
    {
        DataMember::factory()->count(50)->create();
    }
}
