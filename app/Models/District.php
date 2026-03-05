<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'district',
        'province_code',
        'regency_code',
        'district_code',
        'regency_full_code',
        'district_full_code',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    public function regency()
    {
        return $this->belongsTo(Regency::class, 'regency_full_code', 'code');
    }

    public function villages()
    {
        return $this->hasMany(Village::class, 'district_full_code', 'district_full_code');
    }
}
