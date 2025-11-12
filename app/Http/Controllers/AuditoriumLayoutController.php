<?php

namespace App\Http\Controllers;

use App\Models\Auditorium\Auditorium;
use Illuminate\Http\JsonResponse;

class AuditoriumLayoutController extends Controller
{
    public function show(string $id): JsonResponse
    {
        Auditorium::query()->firstOrFail($id);
        
        return response()->json();
    }

}
