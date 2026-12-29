<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;
use App\Models\RegionMonthlyUsage;
use Illuminate\Support\Facades\DB;

class RegionController extends Controller
{
    // ...other methods...

    public function getRegionInfoByName($regionName)
    {
        $region = Region::where('name', $regionName)->first();

        if (!$region) {
            return response()->json(['info' => 'Region not found']);
        }

        return response()->json(['info' => $region->info]);
    }

    public function getAllRegionInfo()
    {
        $regions = Region::all();
        
        $regionInfo = [];
        foreach ($regions as $region) {
            $regionInfo[$region->name] = $region->info;
        }
        
        return response()->json(['info' => $regionInfo]);
    }

    public function regionColor()
    {
        $regions = Region::with('monthlyUsages')->get();

        foreach ($regions as $region) {
            $totalAgriculture = $region->monthlyUsages()->sum('agriculture_usage');
            $totalDomestic = $region->monthlyUsages()->sum('domestic_usage');
            $totalIndustrial = $region->monthlyUsages()->sum('industrial_usage');
    
            $totalAll = $totalAgriculture + $totalDomestic + $totalIndustrial;
    
            $region->totalAll = $totalAll;
        }
    
        return view('map_slo', compact('regions'));
    }
    
}
