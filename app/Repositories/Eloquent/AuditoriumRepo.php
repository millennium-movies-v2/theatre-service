<?php

namespace App\Repositories\Eloquent;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;
use Nette\NotImplementedException;

class AuditoriumRepo implements IAuditoriumRepo
{
    public function findById(string $id): Auditorium
    {
        throw new NotImplementedException();
    }
}