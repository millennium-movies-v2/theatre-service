<?php

namespace App\Repositories\Eloquent;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;

class AuditoriumRepo implements IAuditoriumRepo
{ 
    public function findById(string $id): Auditorium
    {
        return Auditorium::query()
        ->findOrFail($id);
    }
}