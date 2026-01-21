<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\ShopPage;
use App\Livewire\FinalizarPage;
use App\Livewire\EncomendasPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/compras', ShopPage::class);
Route::get('/finalizar/{id}', FinalizarPage::class)->name('finalizar');
Route::get('/encomendas', EncomendasPage::class);