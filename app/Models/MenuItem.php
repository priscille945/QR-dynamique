<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'qr_code_id',
        'name',
        'price',
        'description',
        'is_available',
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }
}