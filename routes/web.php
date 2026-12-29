<?php

use App\Models\Region;
use App\Models\RegionMonthlyUsage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SloController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\CountryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::redirect('/', '/home');
Route::get('/home', [SchoolController::class, 'topSchools'])->name('home');
/*
Route::get('/map_eu', function () {
    return view('map_eu');
})->name('map_eu');
*/

Route::get('/map_eu', [CountryController::class, 'countryColor'])->name('map_eu');

/*
Route::get('/map_slo', function () {
    return view('map_slo');
})->name('map_slo');*/

Route::get('/rmu', function () {
    return view('rmu', ['schools' => App\Models\School::all()]);
})->name('rmu');

//Route::get('/countries/{id}', [CountryController::class, 'show'])->name('countries.show');
//Route::get('/regions/{name}', [SloController::class, 'show'])->name('regions.showSLO');
Route::get('/countries/{name}', [CountryController::class, 'show'])->name('countries.show');
Route::get('/get-all-country-info', [CountryController::class, 'getAllCountryInfo']);

Route::get('/get-region-info/{regionName}', [RegionController::class, 'getRegionInfoByName'])->name('regions.getRegionInfoByName');
Route::get('/calculate-total-water-usage', fn () => response()->json(['total' => RegionMonthlyUsage::sum('agriculture_usage') + RegionMonthlyUsage::sum('domestic_usage') + RegionMonthlyUsage::sum('industrial_usage')]));
Route::get('/get-all-region-info', [RegionController::class, 'getAllRegionInfo']);
Route::get('/showSLO/{regionName}', [ChartController::class, 'showSLO'])->name('showSLO');
Route::get('/map_slo', [RegionController::class, 'regionColor'])->name('map_slo');
Route::get('/get-school-info-by-name/{schoolName}', [SchoolController::class, 'getSchoolInfoByName']);





//Route::get('/map_slo', [SchoolController::class, 'showSchools2'])->name('map_slo');


