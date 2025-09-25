<?php

use App\Http\Controllers\VisitTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/visits-types/list', [VisitTypeController::class, 'getVisitsTypes']);
    Route::post('/visits-types/add', [VisitTypeController::class, 'storeVisitType']);
});
