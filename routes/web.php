<?php

use App\Livewire\Dashboard;
use App\Livewire\GestaoEstoque;
use App\Livewire\Login;
use App\Livewire\Produtos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/produtos', Produtos::class)->name('produtos');
    Route::get('/gestao-estoque', GestaoEstoque::class)->name('gestao-estoque');
    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
