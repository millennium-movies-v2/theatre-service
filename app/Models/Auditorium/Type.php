<?php

namespace App\Models\Auditorium;

use Database\Factories\Auditorium\TypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    /** @use HasFactory<TypeFactory> */
    use HasFactory;

    protected $table = 'auditorium_types';

    protected $fillable = [
        'name',
    ];

    public function auditoriums(): HasMany
    {
        return $this->hasMany(Auditorium::class);
    }
}
