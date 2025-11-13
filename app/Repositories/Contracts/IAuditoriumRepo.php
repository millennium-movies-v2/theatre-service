<?php
namespace App\Repositories\Contracts;

use App\Models\Auditorium\Auditorium;

interface IAuditoriumRepo
{
    public function findById(string $id): Auditorium;
}