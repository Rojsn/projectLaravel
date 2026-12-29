<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_water_dashboard(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('countries', 44);
        $this->assertDatabaseCount('regions', 193);
        $this->assertDatabaseCount('region_monthly_usage', 193 * 12);
        $this->assertDatabaseCount('school', 9);
        $this->get('/')->assertRedirect('/home');
        foreach (['home','map_slo','map_eu','showSLO/Bled','countries/Germany','rmu',
                  'calculate-total-water-usage','get-all-region-info','get-all-country-info'] as $url) {
            $this->get('/'.$url)->assertOk();
        }
        $this->get('/get-school-info-by-name/'.rawurlencode('OŠ Livada'))->assertJsonPath('school.name', 'OŠ Livada');
        $this->get('/showSLO/Ljubljana')->assertViewHas('chartData', fn ($data) => count($data) === 12)->assertSee('OŠ Livada');
    }
}
