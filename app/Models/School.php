<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $table = 'school';
    protected $fillable = ['name', 'address', 'points', 'region_id'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}

