<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SaidaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/produto', [ProdutoController::class, 'index']);
Route::post('/produto', [ProdutoController::class, 'store']);
Route::put('/produto/{id}', [ProdutoController::class, 'update']);
Route::delete('/produto/{id}', [ProdutoController::class, 'delete']);

Route::get('/cliente', [ClienteController::class, 'index']);
Route::post('/cliente', [ClienteController::class, 'store']);

Route::get('/entrada', [EntradaController::class, 'index']);
Route::post('/entrada', [EntradaController::class, 'store']);
Route::delete('/entrada/{id}', [EntradaController::class, 'delete']);

Route::get('/saida', [SaidaController::class, 'index']);
Route::post('/saida', [SaidaController::class, 'store']);
Route::delete('/saida/{id}', [SaidaController::class, 'delete']);