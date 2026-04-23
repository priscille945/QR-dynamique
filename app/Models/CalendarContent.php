<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarContent extends Model
{
    use HasFactory;

    // Cette ligne autorise l'insertion des données
    protected $fillable = [
        'qr_code_id',
        'label',
        'start_date',
        'end_date',
        'url'
    ];
}
