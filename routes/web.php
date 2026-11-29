<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EditoraController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\LeitorController;
use App\Http\Controllers\LivroController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::middleware('checkIsNotLogged')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    
});


Route::middleware('checkIsLogged')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/autores', [AutorController::class, 'index'])->name('autores.index');
    Route::get('/autores/novo', [AutorController::class, 'create'])->name('autores.create');
    Route::post('/autores', [AutorController::class, 'store'])->name('autores.store');
    Route::get('/autores/{id}/editar', [AutorController::class, 'edit'])->name('autores.edit');
    Route::put('/autores/{id}', [AutorController::class, 'update'])->name('autores.update');
    Route::delete('/autores/{id}', [AutorController::class, 'destroy'])->name('autores.destroy');

    Route::get('/livros', [LivroController::class, 'index'])->name('livros.index');
    Route::get('/livros/novo', [LivroController::class, 'create'])->name('livros.create');
    Route::post('/livros', [LivroController::class, 'store'])->name('livros.store');
    Route::get('/livros/{id}/editar', [LivroController::class, 'edit'])->name('livros.edit');
    Route::put('/livros/{id}', [LivroController::class, 'update'])->name('livros.update');
    Route::delete('/livros/{id}', [LivroController::class, 'destroy'])->name('livros.destroy');
    Route::get('/livros/pdf', [LivroController::class, 'pdf'])->name('livros.pdf');

    Route::get('/generos', [GeneroController::class, 'index'])->name('generos.index');
    Route::get('/generos/novo', [GeneroController::class, 'create'])->name('generos.create');
    Route::post('/generos', [GeneroController::class, 'store'])->name('generos.store');
    Route::get('/generos/{id}/editar', [GeneroController::class, 'edit'])->name('generos.edit');
    Route::put('/generos/{id}', [GeneroController::class, 'update'])->name('generos.update');
    Route::delete('/generos/{id}', [GeneroController::class, 'destroy'])->name('generos.destroy');

    Route::get('/editoras', [EditoraController::class, 'index'])->name('editoras.index');
    Route::get('/editoras/novo', [EditoraController::class, 'create'])->name('editoras.create');
    Route::post('/editoras', [EditoraController::class, 'store'])->name('editoras.store');
    Route::get('/editoras/{id}/editar', [EditoraController::class, 'edit'])->name('editoras.edit');
    Route::put('/editoras/{id}', [EditoraController::class, 'update'])->name('editoras.update');
    Route::delete('/editoras/{id}', [EditoraController::class, 'destroy'])->name('editoras.destroy');

    Route::get('/leitores', [LeitorController::class, 'index'])->name('leitores.index');
    Route::get('/leitores/novo', [LeitorController::class, 'create'])->name('leitores.create');
    Route::post('/leitores', [LeitorController::class, 'store'])->name('leitores.store');
    Route::get('/leitores/{id}/editar', [LeitorController::class, 'edit'])->name('leitores.edit');
    Route::put('/leitores/{id}', [LeitorController::class, 'update'])->name('leitores.update');
    Route::delete('/leitores/{id}', [LeitorController::class, 'destroy'])->name('leitores.destroy');

    Route::get('/emprestimos', [EmprestimoController::class, 'index'])->name('emprestimos.index');
    Route::get('/emprestimos/novo', [EmprestimoController::class, 'create'])->name('emprestimos.create');
    Route::post('/emprestimos', [EmprestimoController::class, 'store'])->name('emprestimos.store');
    Route::put('/emprestimos/{id}/devolver', [EmprestimoController::class, 'devolver'])->name('emprestimos.devolver');
    Route::delete('/emprestimos/{id}', [EmprestimoController::class, 'destroy'])->name('emprestimos.destroy');

    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register'])->name('register.store');
    
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

    

});