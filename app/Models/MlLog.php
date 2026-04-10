<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MlLog extends Model
{
    protected $fillable = [
        'request_payload',
        'response_payload',
        'status',
        'latency',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
    ];
}
