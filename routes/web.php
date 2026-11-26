<?php

use App\Livewire\PessoaCreate;
use Illuminate\Support\Facades\Route;

Route::get('/pessoaCreate', PessoaCreate::class)->name('pessoaCreate');