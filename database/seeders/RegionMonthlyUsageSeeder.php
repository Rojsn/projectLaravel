<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use App\Models\RegionMonthlyUsage;

class RegionMonthlyUsageSeeder extends Seeder
{
    public function run()
    {
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December',
        ];

        // Loop through each month and insert data for both region IDs
        foreach ($months as $month) {
            RegionMonthlyUsage::create([
                'region_id' => 1,
                'month' => $month,
                'agriculture_usage' => rand(50, 500),
                'domestic_usage' => rand(50, 500),
                'industrial_usage' => rand(50, 500),
            ]);

            RegionMonthlyUsage::create([
                'region_id' => 2,
                'month' => $month,
                'agriculture_usage' => rand(50, 500),
                'domestic_usage' => rand(50, 500),
                'industrial_usage' => rand(50, 500),
            ]);
        }
    }
}


