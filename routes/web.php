<?php
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\MovimentacaoController;
use Illuminate\Support\Facades\Route;

Route::resource('categorias', CategoriaController::class);

Route::resource('produtos', ProdutoController::class);

Route::resource('movimentacoes', MovimentacaoController::class)
    ->parameters(['movimentacoes' => 'movimentacao']);

Route::get('/', function () {
    return view('welcome');
});
