<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/employees/list', [EmployeeController::class, 'getEmployees']);
    Route::post('/employees/add', [EmployeeController::class, 'storeEmployee']);
    Route::get('positions/list', [PositionController::class, 'getPositions']);
});
