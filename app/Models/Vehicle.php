<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'merk',
        'tipe_motor',
        'kategori',
        'tahun',
    ];

    public function serviceRecords()
    {
        return $this->hasMany(ServiceRecord::class);
    }
}
