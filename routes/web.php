<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Rotas para usuários não autenticados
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

// Rotas para usuários autenticados
Route::middleware('auth')->group(function () {

    // Categorias
    Route::resource('categorias', CategoriaController::class);

    // Produtos
    Route::resource('produtos', ProdutoController::class);

    // Movimentações de estoque
    Route::resource('movimentacoes', MovimentacaoController::class)
        ->parameters(['movimentacoes' => 'movimentacao'])
        ->only(['index', 'create', 'store', 'show']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
            
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
});