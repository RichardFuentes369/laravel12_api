<?php

use App\Http\Controllers\LibroController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/book', [LibroController::class, 'get']);
Route::get('/book/{idBook}', [LibroController::class, 'find']);
Route::post('/book', [LibroController::class, 'new']);
Route::put('/book/{idBook}', [LibroController::class, 'put']);
Route::delete('/book/{idBook}', [LibroController::class, 'delete']);
