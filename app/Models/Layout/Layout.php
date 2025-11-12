<?php

namespace App\Models\Layout;

use Database\Factories\Layout\LayoutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layout extends Model
{
    /** @use HasFactory<LayoutFactory> */
    use HasFactory;

    protected $table = 'seat_layouts';

    protected $fillable = [
        'name',
    ];
}
