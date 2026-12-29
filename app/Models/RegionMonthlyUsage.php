<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionMonthlyUsage extends Model
{
    protected $table = 'region_monthly_usage';
    protected $fillable = ['month', 'agriculture_use', 'domestic_use', 'industrial_use'];

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

}



