<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $primaryKey = 'district_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'city_id',
        'district_id',
        'name'
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_id');
    }
}
