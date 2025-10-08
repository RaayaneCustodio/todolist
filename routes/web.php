<?php

use App\Http\Controllers\TarefaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TarefaController::class, 'index']) ->name ('home');
Route::get('/create', [TarefaController::class, 'create']) ->name ('home.create');
