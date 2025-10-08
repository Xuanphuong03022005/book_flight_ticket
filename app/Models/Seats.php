<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seats extends Model
{
     protected $fillable = [
        'airline_id',
        'seat_class_id',
        'row_number',
        'seat_position',
        'seat_number',
        'status'
    ];
}

