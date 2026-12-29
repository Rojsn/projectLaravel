<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    public function show($name)
    {
        $country = Country::where('name', $name)->first();

        if (!$country) {
            abort(404, 'Country not found');
        }

        return view('countries.show', ['country' => $country]);

    }

    public function getAllCountryInfo()
    {
        $countries = Country::all();
        
        $countryInfo = [];
        foreach ($countries as $country) {
            $countryInfo[$country->name] = $country->info;
        }
        
        return response()->json(['info' => $countryInfo]);
    }

    public function countryColor()
    {
        $countries = Country::all()->map(function ($country) {
            $totalAgriculture = $country->agriculture_usage;
            $totalDomestic = $country->domestic_usage;
            $totalIndustrial = $country->industrial_usage;
    
            $totalAll = $totalAgriculture + $totalDomestic + $totalIndustrial;
    
            // Create a new associative array with country data and total usage
            return [
                'name' => $country->name,
                'totalAll' => $totalAll,
                'country' => $country,
            ];
        });
    
        return view('map_eu', compact('countries'));
    }
    
}




