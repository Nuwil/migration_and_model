<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Resource route for tasks (creates all CRUD routes)
Route::resource('tasks', TaskController::class);

// Additional custom route for toggling task completion
Route::put('/tasks/{task}/toggle-complete', [TaskController::class, 'toggleComplete'])
    ->name('tasks.toggle-complete');