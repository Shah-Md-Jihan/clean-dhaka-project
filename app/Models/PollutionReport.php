<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PollutionReport extends Model
{
    protected $fillable = [
        'name',
        'location',
        'descriptions',
        'image',
    ];
}
