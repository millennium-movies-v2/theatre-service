<?php

use App\Http\Controllers\AuditoriumLayoutController;
use Illuminate\Support\Facades\Route;

Route::get('/auditoriums/{id}/layout', [AuditoriumLayoutController::class, 'show'])
->name('auditoriums.show.layout');
