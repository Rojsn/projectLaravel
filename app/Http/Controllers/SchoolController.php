<?php

namespace App\Http\Controllers;
use App\Models\Region;


use App\Models\School;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function showSchools($regionName)
    {
        $region = Region::where('name', $regionName)->first();

        if (!$region) {
            abort(404);
        }

        $regionSchools = School::where('region_id', $region->id)->get();

        if ($regionSchools) {
            return view('regions.showSLO', compact('regionSchools'));
        } else {
            return view('region_not_found');
        }
    }

    public function getSchoolInfoByName($schoolName)
    {
        $school = School::where('name', $schoolName)->first();
    
        return response()->json(['school' => $school]);
    }

    public function topSchools()
    {
        $topSchool = School::orderBy('points', 'desc')
        ->limit(3)
        ->get();

        return view('home', ['topSchool' => $topSchool]);
    }

}
