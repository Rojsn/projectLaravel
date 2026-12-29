<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $fillable = ['name', 'info', 'points'];
    
    public function monthlyUsages()
    {
        return $this->hasMany(RegionMonthlyUsage::class, 'region_id');
    }

    public function schools()
    {
        return $this->hasMany(School::class, 'region_id');
    }

    public function totalMonthlyUsage()
    {
        return $this->hasMany(RegionMonthlyUsage::class, 'region_id')
            ->selectRaw('region_id, SUM(agriculture_usage) as total_agriculture_use')
            ->selectRaw('region_id, SUM(domestic_usage) as total_domestic_use')
            ->selectRaw('region_id, SUM(industrial_usage) as total_industrial_use')
            ->groupBy('region_id');
    }
    
}
