<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Livewire\Login;
use App\Livewire\ProductIndex;
use App\Livewire\ProductCreate;
use App\Livewire\ProductEdit;

Route::get('/login', Login::class);
Route::get('/produtos', ProductIndex::class);
Route::get('/produtos/create', ProductCreate::class);
Route::get('/produtos/edit/{id}', ProductEdit::class);