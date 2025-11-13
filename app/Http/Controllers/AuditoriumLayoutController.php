<?php

namespace App\Http\Controllers;

use App\Http\Resources\Auditorium\AuditoriumResource;
use App\Services\AuditoriumService;

class AuditoriumLayoutController extends Controller
{
    public function __construct(
        protected AuditoriumService $auditoriumService
        )
    {
    }

    public function show(string $id): AuditoriumResource
    {
        $auditorium = $this->auditoriumService->getLayoutById($id);
        
        return new AuditoriumResource($auditorium);
    }

}
