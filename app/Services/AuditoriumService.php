<?php

namespace App\Services;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;

class AuditoriumService
{
    public function __construct(
        protected IAuditoriumRepo $auditoriumRepo
    ){}

    public function getLayoutById(string $id): Auditorium
    {
        return $this->auditoriumRepo->findById($id);
    }
}