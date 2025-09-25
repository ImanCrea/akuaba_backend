<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/departments/list', [\App\Http\Controllers\DepartmentController::class, 'getDepartments']);
    Route::post('/departments/add', [\App\Http\Controllers\DepartmentController::class, 'storeDepartment']);
});
