<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $countries = [
            ['name' => 'Albania', 'info' => 'Albania uses 1500l of water', 'agriculture_usage' => 600, 'domestic_usage' => 700, 'industrial_usage' => 200],
            ['name' => 'Germany', 'info' => 'Germany uses 4300l of water', 'agriculture_usage' => 1500, 'domestic_usage' => 2500, 'industrial_usage' => 350],
            // Add more countries with water usage data
        ];

        foreach ($countries as $country) {
            DB::table('countries')->insert($country);
        }
    }
}


