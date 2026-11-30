<?php

use App\Livewire\PessoaCreate;
use App\Livewire\PessoaIndex;
use Illuminate\Support\Facades\Route;

Route::get('/pessoaCreate', PessoaCreate::class)->name('pessoaCreate');
Route::get('/pessoaIndex', PessoaIndex::class)->name('pessoaIndex');