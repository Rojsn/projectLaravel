<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\School;
use Illuminate\Http\Request;
use App\Models\RegionMonthlyUsage;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{

    public function showRegionChart($regionName)
    {
        $allRegions = Region::all();
        $monthlyUsageData = [];
        
        foreach ($allRegions as $region) {
            $usageData = DB::select('select * from RegionMonthlyUsage');
            $monthlyUsageData[$region->name] = $usageData;

        }
        return view('regions.showSLO')->with('monthlyUsageData', $monthlyUsageData);
    }

    public function showSLO($regionName)
    {
        $region = Region::where('name', $regionName)->first();

        if (!$region) {
            abort(404);
        }

        $regionMonthlyUsage = RegionMonthlyUsage::where('region_id', $region->id)->get();

        $chartData = [];
        foreach ($regionMonthlyUsage as $usage) {
            $chartData[] = [
                'month' => $usage->month,
                'agriculture_usage' => (float) $usage->agriculture_usage,
                'domestic_usage' => (float) $usage->domestic_usage,
                'industrial_usage' => (float) $usage->industrial_usage,
            ];
        }

        $schoolData = School::where('region_id', $region->id)
        ->orderBy('points', 'desc')
        ->limit(4)
        ->get();

        return view('regions.showSLO', ['region' => $region, 'chartData' => $chartData, 'schoolData' => $schoolData]);
    }
}




