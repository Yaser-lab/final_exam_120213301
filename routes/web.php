<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
Route::get('tasks', [TaskController::class,'index'])->name('tasks.index');
Route::get('tasks/create', [TaskController::class, 'create'])->name('tasks.create');
Route::get('tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
Route::post('tasks/store', [TaskController::class, 'store'])->name('tasks.store');
Route::put('tasks/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('tasks/delete/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy'); 
Route::get('tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed'); 
Route::get('tasks/restore/{id}', [TaskController::class, 'restore'])->name('tasks.restore'); 
Route::delete('tasks/force/{id}', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete'); 