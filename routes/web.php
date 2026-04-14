<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstoqueController;
use App\Http\Controllers\ProdutoWebController;
use Illuminate\Support\Facades\Route;

// Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas protegidas por autenticação
Route::middleware('auth')->group(function () {
    // Tela principal
    Route::get('/home', function () {
        return view('home');
    })->name('home');

    // Cadastro de Produtos
    Route::get('/produtos', [ProdutoWebController::class, 'index'])->name('produtos.index');
    Route::get('/produtos/criar', [ProdutoWebController::class, 'create'])->name('produtos.create');
    Route::post('/produtos', [ProdutoWebController::class, 'store'])->name('produtos.store');
    Route::get('/produtos/{id}/editar', [ProdutoWebController::class, 'edit'])->name('produtos.edit');
    Route::put('/produtos/{id}', [ProdutoWebController::class, 'update'])->name('produtos.update');
    Route::delete('/produtos/{id}', [ProdutoWebController::class, 'destroy'])->name('produtos.destroy');

    // Gestão de Estoque
    Route::get('/estoque', [EstoqueController::class, 'index'])->name('estoque.index');
    Route::post('/estoque/movimentar', [EstoqueController::class, 'registrarMovimentacao'])->name('estoque.movimentar');
});
