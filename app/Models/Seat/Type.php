<?php

namespace App\Models\Seat;

use App\Models\Layout\Seat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    /** @use HasFactory<\Database\Factories\Seat\TypeFactory> */
    use HasFactory;

    protected $table = 'seat_types';

    protected $fillable = [
        'name',
    ];

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}
