<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $fillable = [
        'qr_code_id',
        'ip_address',
        'country',
        'city',
        'device',
        'browser',
        'os',
    ];
}