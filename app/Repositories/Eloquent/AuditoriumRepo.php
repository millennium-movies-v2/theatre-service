<?php

namespace App\Repositories\Eloquent;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;

class AuditoriumRepo implements IAuditoriumRepo
{
    protected array $relationships = [
        'type',
        'layout',
        'layout.rows',
        'layout.rows.seats',
        'layout.rows.seats.type',
    ];

    public function findById(string $id): Auditorium
    {
        return Auditorium::query()
        ->with($this->relationships)
        ->findOrFail($id);
    }
}