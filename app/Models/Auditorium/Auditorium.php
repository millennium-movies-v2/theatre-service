<?php

namespace App\Models\Auditorium;

use App\Models\Layout\Layout;
use Database\Factories\Auditorium\AuditoriumFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Auditorium extends Model
{
    /** @use HasFactory<AuditoriumFactory> */
    use HasFactory;

    protected $table = 'auditoriums';

    protected $fillable = [
        'type_id',
        'layout_id',
        'name',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function layout(): BelongsTo
    {
        return $this->belongsTo(Layout::class);
    }
}
