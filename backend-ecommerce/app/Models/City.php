<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $primaryKey = 'city_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'province_id',
        'city_id',
        'name'
    ];

    /**
     * province
     *
     * @return void
     */
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
