<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;

class SchoolsTableSeeder extends Seeder
{
    public function run()
    {
        School::create([
            'name' => 'OŠ Trnovo',
            'address' => 'Karunova ulica 14a, Ljubljana',
            'points' => rand(40, 300),
            'region_id' => 2,
        ]);

        School::create([
            'name' => 'OŠ Ledina',
            'address' =>'Komenskega ulica 19, Ljubljana',
            'points' => rand(40, 300),
            'region_id' => 2,
        ]);

        School::create([
            'name' => 'OŠ Livada',
            'address' => 'Ulica Dušana Kraigherja 2, Ljubljana',
            'points' => rand(40, 300),
            'region_id' => 2,
        ]);

    }
}

