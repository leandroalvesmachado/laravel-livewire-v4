<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', Home::class);

// geralmente para componentes de pagin
// usando a chamada Route::Livewire ele vai ser renderizado dentro do app.blade.php
Route::livewire('/', 'pages::home.index');
