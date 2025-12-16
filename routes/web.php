<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskManagerController;
use App\Http\Controllers\TaskController;

Route::get('/login', [TaskManagerController::class, 'showLogin'])->name('login');
Route::post('/login', [TaskManagerController::class, 'login']);
Route::post('/logout', [TaskManagerController::class, 'logout'])->name('logout');
// FUERA del middleware auth (acceso público)
Route::get('/register', [TaskManagerController::class, 'showRegister'])->name('register.show');
Route::post('/register', [TaskManagerController::class, 'register'])->name('register');


Route::middleware('auth.api')->group(function () {
    // ========== PROYECTOS ==========
    Route::get('/projects', [TaskManagerController::class, 'projects'])->name('projects');
    Route::post('/projects', [TaskManagerController::class, 'createProject'])->name('projects.create');
    Route::put('/projects/{id}', [TaskManagerController::class, 'updateProject'])->name('projects.update');
    Route::delete('/projects/{id}', [TaskManagerController::class, 'deleteProject'])->name('projects.delete');
    Route::post('/projects/{id}/archive', [TaskManagerController::class, 'archiveProject'])->name('projects.archive');
    Route::post('/projects/{id}/unarchive', [TaskManagerController::class, 'unarchiveProject'])->name('projects.unarchive');

    // ========== TAREAS ==========
    // Listar tareas
    Route::get('/projects/{projectId}/tasks', [TaskController::class, 'index'])->name('tasks.index');
    
    // Crear tarea
    Route::get('/projects/{projectId}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/projects/{projectId}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    
    // Editar tarea
    Route::get('/projects/{projectId}/tasks/{taskId}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/projects/{projectId}/tasks/{taskId}', [TaskController::class, 'update'])->name('tasks.update');
    
    // Acciones tarea
    Route::post('/projects/{projectId}/tasks/{taskId}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::delete('/projects/{projectId}/tasks/{taskId}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    

    // RUTA ANTIGUA (mantener por compatibilidad)
    Route::get('/projects/{id}/tasks', [TaskManagerController::class, 'showTasks'])->name('tasks.show.old');
});