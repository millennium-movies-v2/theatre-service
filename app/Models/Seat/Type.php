<?php

namespace App\Models\Seat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    /** @use HasFactory<\Database\Factories\Seat\TypeFactory> */
    use HasFactory;

    protected $table = 'seat_types';

    protected $fillable = [
        'name',
    ];
}
