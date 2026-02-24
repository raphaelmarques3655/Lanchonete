<?php

use App\Livewire\ClienteEdit;
use Illuminate\Support\Facades\Route;

Route::get('/clientes', function () {
    return view('clientes');
    
});
Route::get('/produtos', function () {
    return view('produtos');
    
});
Route::get('/funcionarios', function () {
    return view('funcionarios');
    
});
Route::get('/pedidos', function () {
    return view('pedidos');
    
});
Route::get('/cliente/editar/{id}', ClienteEdit::class)
    ->name('cliente.editar');

