<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api')->name('logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api')->name('refresh');
    Route::post('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
});*/

require __DIR__ . '/auth/auth.php';
require __DIR__ . '/employee/employee.php';
require __DIR__ . '/visit/visit.php';
require __DIR__ . '/visit/visit-type.php';
require __DIR__ . '/department/department.php';

