<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtxeaController;
use App\Http\Controllers\AlokailuaController;

Route::get('/', [EtxeaController::class, 'index'])->name('etxeak.index');
Route::get('/etxeak/{etxea}/edit', [EtxeaController::class, 'edit'])->name('etxeak.edit');
Route::put('/etxeak/{etxea}', [EtxeaController::class, 'update'])->name('etxeak.update');

Route::get('/alokailuak', [AlokailuaController::class, 'index'])->name('alokailuak.index');
Route::get('/alokailuak/{alokailua}/edit', [AlokailuaController::class, 'edit'])->name('alokailuak.edit');
Route::put('/alokailuak/{alokailua}', [AlokailuaController::class, 'update'])->name('alokailuak.update');
Route::delete('/alokailuak/{alokailua}', [AlokailuaController::class, 'destroy'])->name('alokailuak.destroy');
