<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vcard extends Model
{
    protected $fillable = [
        "qr_code_id",
        "name",
        "phone",
        "email",
        "company",
        "poste",
    ];
}