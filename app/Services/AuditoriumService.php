<?php

namespace App\Services;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;
use Nette\NotImplementedException;

class AuditoriumService
{
    public function __construct(
        protected IAuditoriumRepo $auditoriumRepo
    ){}

    public function getLayoutById(string $id): Auditorium
    {
        throw new NotImplementedException();
    }
}