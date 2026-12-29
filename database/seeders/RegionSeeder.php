<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $region = [
            ['name' => 'Bled', 'info' => 'Bled uses 650l of water','points' => 600 ,'agriculture_usage' => 250, 'domestic_usage' => 100, 'industrial_usage' => 300],
            ['name' => 'Ljubljana', 'info' => 'Ljubljana uses 1200l of water', 'points' => 2000,'agriculture_usage' => 400, 'domestic_usage' => 600, 'industrial_usage' => 200],
        ];

        foreach ($region as $region) {
            DB::table('regions')->insert($region);
        }
    }
}
