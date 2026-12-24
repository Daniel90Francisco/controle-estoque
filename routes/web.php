<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate')
        ->middleware('throttle:5,1');

});

Route::middleware('auth')->group(function () {

    Route::resource('categorias', CategoriaController::class);

    Route::resource('produtos', ProdutoController::class);

    Route::resource('movimentacoes', MovimentacaoController::class)
        ->parameters(['movimentacoes' => 'movimentacao']);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});