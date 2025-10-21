<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:10,1'])->group(function () {
    Route::get('/todos', [TodoController::class, 'index']);
    Route::post('/todos', [TodoController::class, 'store']);
    Route::post('/todos/{uuid}/toggle', [TodoController::class, 'toggleStatus']);
    Route::delete('/todos/{uuid}', [TodoController::class, 'destroy']);
});
