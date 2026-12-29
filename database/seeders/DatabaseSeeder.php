<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    // Match the exact place names used as keys by the original SVG maps.
    private function names(string $view, string $element): array
    {
        $html = file_get_contents(resource_path("views/$view.blade.php"));
        preg_match_all('/<'.$element.'\b[^>]*\bname="([^"]+)"/u', $html, $matches);
        return array_unique($matches[1]);
    }

    private function sample(string $name, int $month, int $scale): array
    {
        $values = [];
        foreach (['agriculture_usage', 'domestic_usage', 'industrial_usage'] as $sector) {
            $value = hexdec(substr(hash('sha256', "$name:$sector:$month"), 0, 6));
            $values[$sector] = (100 + $value % 400 + crc32($name) % 400) * $scale;
        }
        return $values;
    }

    public function run(): void
    {
        DB::transaction(function () {
            foreach (['regions', 'countries', 'region_monthly_usage', 'school'] as $table) {
                if (DB::table($table)->exists()) {
                    $this->command?->warn('Existing data detected. Skipping demo data.');
                    return;
                }
            }

            foreach ($this->names('map_eu', 'path') as $name) {
                $values = $this->sample($name, 0, 10);
                DB::table('countries')->insert($values + [
                    'name' => $name, 'info' => $name . ': ' . array_sum($values) . ' L',
                ]);
            }

            foreach ($this->names('map_slo', 'path') as $name) {
                $monthly = [];
                $total = 0;
                for ($i = 1; $i <= 12; $i++) {
                    $values = $this->sample($name, $i, 1);
                    $total += array_sum($values);
                    $monthly[] = $values + ['month' => date('F', mktime(12, 0, 0, $i, 1, 2024))];
                }
                $id = DB::table('regions')->insertGetId([
                    'name' => $name, 'info' => "$name: $total L", 'points' => 0,
                ]);
                foreach ($monthly as $row) {
                    DB::table('region_monthly_usage')->insert($row + ['region_id' => $id]);
                }
            }

            $schools = array_unique(array_merge($this->names('map_slo', 'image'), ['OŠ Trnovo', 'OŠ Ledina']));
            foreach ($schools as $name) {
                $city = in_array($name, ['OŠ Livada', 'OŠ Trnovo', 'OŠ Ledina']) ? 'Ljubljana' : 'Zasavska';
                $id = DB::table('regions')->where('name', $city)->value('id');
                $points = 40 + crc32($name) % 261;
                DB::table('school')->insert([
                    'name' => $name, 'address' => $city, 'points' => $points, 'region_id' => $id,
                ]);
                DB::table('regions')->where('id', $id)->increment('points', $points);
            }
        });
    }
}
