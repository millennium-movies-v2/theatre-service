<?php

namespace App\Models\Layout;

use App\Models\Seat\Type;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    /** @use HasFactory<\Database\Factories\Layout\SeatFactory> */
    use HasFactory;

    protected $table = 'seats';

    protected $fillable = [
        'row_id',
        'type_id',
        'label',
        'position',
    ];

    public function row(): BelongsTo
    {
        return $this->belongsTo(Row::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }
}
