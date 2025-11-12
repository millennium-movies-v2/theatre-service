<?php

namespace App\Models\Auditorium;

use Database\Factories\Auditorium\TypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    /** @use HasFactory<TypeFactory> */
    use HasFactory;

    protected $table = 'auditorium_types';

    protected $fillable = [
        'name',
    ];
}
