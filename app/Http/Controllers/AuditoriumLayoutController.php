<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class AuditoriumLayoutController extends Controller
{
    public function show(string $id): JsonResponse
    {
        return response()->json();
    }

}
