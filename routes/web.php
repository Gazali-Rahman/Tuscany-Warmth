<?php

use App\Livewire\First;
use Illuminate\Support\Facades\Route;


Route::get('/', First::class);
Route::get('/home', \App\Livewire\Home::class)->name('home');
