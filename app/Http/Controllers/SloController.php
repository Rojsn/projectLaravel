<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class SloController extends Controller
{
    public function show($name)
    {
        $region = Region::where('name', $name)->first();

        if (!$region) {
            abort(404, 'Region not found');
        }

        return view('regions.showSLO', ['region' => $region]);

    }
}
