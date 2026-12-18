<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EtxeaApiController;

Route::get('/etxeak', [EtxeaApiController::class, 'index']);
Route::get('/etxeak/{etxea}', [EtxeaApiController::class, 'show']);
Route::delete('/etxeak/{etxea}', [EtxeaApiController::class, 'destroy']);