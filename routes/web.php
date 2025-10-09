<?php

use App\Http\Controllers\TarefaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TarefaController::class, 'index']);
Route::post('/tarefas', [TarefaController::class, 'store']);
Route::get('/tarefas/criar', [TarefaController::class, 'create']);
Route::patch('/tarefas/{tarefa}', [TarefaController::class, 'update']);
Route::delete('/tarefas/{tarefa}', [TarefaController::class, 'destroy']);