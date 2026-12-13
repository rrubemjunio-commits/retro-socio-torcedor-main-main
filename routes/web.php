<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\IngressoController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SocioController;
use App\Http\Middleware\RedirectGuestsToRegistration;
use App\Models\Categoria;
use Illuminate\Support\Facades\Route;

// Páginas públicas
Route::get('/', function () {
    $categorias = Categoria::where('nome', '!=', 'Lanches')
        ->orderBy('nome')
        ->get();

    return view('home', compact('categorias'));
})->name('home');

Route::view('/jogos', 'jogos.index')->name('jogos.index');

Route::get('/ingressos', [IngressoController::class, 'index'])->name('ingressos.index');
Route::post('/ingressos', [IngressoController::class, 'store'])
    ->middleware(RedirectGuestsToRegistration::class)
    ->name('ingressos.store');

// Cadastro e assinatura
Route::get('/cadastro', [SocioController::class, 'create'])->name('socios.create');
Route::get('/cadastro/novo', [SocioController::class, 'form'])->name('socios.form');
Route::post('/cadastro', [SocioController::class, 'store'])->name('socios.store');

Route::get('/pagamento/{plano}', [PagamentoController::class, 'show'])
    ->middleware(RedirectGuestsToRegistration::class)
    ->name('pagamento.show');
Route::post('/pagamento/{plano}/confirmar', [PagamentoController::class, 'confirmar'])
    ->middleware(RedirectGuestsToRegistration::class)
    ->name('pagamento.confirmar');

// Visitantes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Sócio autenticado
Route::middleware('auth')->group(function () {
    Route::get('/minha-conta', [SocioController::class, 'minhaConta'])->name('conta.show');
    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
});

// Administração
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/socios', [SocioController::class, 'index'])->name('socios.index');

    Route::get('/produtos/cadastro', [ProdutoController::class, 'create'])->name('produtos.create');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');

    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::get('/categorias/cadastro', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
});

// Encerramento de sessão
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
