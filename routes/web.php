<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\EscolaController;
use App\Http\Controllers\TurmaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

route::get('/user', [UserController::class, 'index'])->name('users.index');
route::post('/user', [UserController::class, 'store'])->name('users.store');
route::get('/user/create', [UserController::class, 'create'])->name('users.create');
route::get('/user/{user}', [UserController::class, 'show'])->name('users.show');
route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
route::put('/user/{user}', [UserController::class, 'update'])->name('users.update');
route::delete('/user/{user}', [UserController::class, 'destroy'])->name('users.destroy');


route::get('/escola', [EscolaController::class, 'index'])->name('escola.index');
route::post('/escola', [EscolaController::class, 'store']);
route::get('/escola/{escola}', [EscolaController::class, 'show']);
route::put('/escola/{escola}', [EscolaController::class, 'update']);
route::delete('/escola/{escola}', [EscolaController::class, 'destroy']);

route::get('/turma', [TurmaController::class, 'index'])->name('turma.index');
route::post('/turma', [TurmaController::class, 'store']);
route::get('/turma/{turma}', [TurmaController::class, 'show']);
route::put('/turma/{turma}', [TurmaController::class, 'update']);
route::delete('/turma/{turma}', [TurmaController::class, 'destroy']);
