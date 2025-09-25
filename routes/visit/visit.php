<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitController;

Route::middleware('auth:api')->group(function () {
    Route::get('/visits/list', [VisitController::class, 'getVisits']);
    Route::get('/visits/list/{id}', [VisitController::class, 'getAVisit']);
    Route::post('/visits/add', [VisitController::class, 'storeVisit']);
    Route::post('/visits/edit/{id}', [VisitController::class, 'updateVisit']);
    Route::post('/visits/bulk-delete', [VisitController::class, 'deleteVisits']);
});
