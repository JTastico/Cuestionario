<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    protected $guarded = []; 

    protected $casts = [
        'ods_objetivos' => 'array',
    ];
}