<?php

use App\Http\Controllers\FacilityScanController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/facilities/lookup/{code}', [FacilityScanController::class, 'lookup']);
});
