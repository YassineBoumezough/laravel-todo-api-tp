<?php
use App\Http\Controllers\TodoController;

Route::apiResource('todos', TodoController::class);

Route::patch('todos/{id}/complete', [TodoController::class, 'complete']);

Route::apiResource('products', ProductController::class);
