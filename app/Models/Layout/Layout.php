<?php

namespace App\Models\Layout;

use App\Models\Auditorium\Auditorium;
use Database\Factories\Layout\LayoutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layout extends Model
{
    /** @use HasFactory<LayoutFactory> */
    use HasFactory;

    protected $table = 'seat_layouts';

    protected $fillable = [
        'name',
    ];

    public function auditoriums(): HasMany
    {
        return $this->hasMany(Auditorium::class);
    }

    public function rows(): HasMany
    {
        return $this->hasMany(Row::class);
    }
}
