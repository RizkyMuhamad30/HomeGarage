<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRecord extends Model
{
    protected $fillable = [
        'vehicle_id',
        'km_tempuh',
        'gejala_code',
        'predicted_kerusakan',
        'predicted_waktu',
        'actual_kerusakan',
        'actual_waktu',
        'validated_by_mechanic',
        'status',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
