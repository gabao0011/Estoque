<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Estoque;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/estoque', Estoque::class)->name('estoque');
