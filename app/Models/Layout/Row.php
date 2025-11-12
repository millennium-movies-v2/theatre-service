<?php

namespace App\Models\Layout;

use Database\Factories\Layout\RowFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Row extends Model
{
    /** @use HasFactory<RowFactory> */
    use HasFactory;

    protected $table = 'seat_rows';

    protected $fillable = [
        'layout_id',
        'label',
        'position',
    ];

    public function layout(): BelongsTo
    {
        return $this->belongsTo(Layout::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}
