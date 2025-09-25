<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/employees/list', [EmployeeController::class, 'getEmployees']);
    Route::get('/employees/list/{id}', [EmployeeController::class, 'getAnEmployee']);
    Route::post('/employees/add', [EmployeeController::class, 'storeEmployee']);
    Route::post('/employees/edit/{id}', [EmployeeController::class, 'updateEmployee']);
    Route::post('/employees/bulk-delete', [EmployeeController::class, 'deleteEmployees']);
    Route::get('positions/list', [PositionController::class, 'getPositions']);
});
