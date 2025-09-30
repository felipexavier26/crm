<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Mail;

use App\Mail\NovoColaboradorMail;
use App\Models\Colaborador;


// Redireciona a rota raiz para a tela de login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas protegidas por autenticação e verificação de email
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Colaboradores
    Route::get('/colaboradores', [ColaboradorController::class, 'index'])->name('colaboradores.index');
    Route::get('/colaboradores/create', [ColaboradorController::class, 'create'])->name('colaboradores.create');
    Route::post('/colaboradores', [ColaboradorController::class, 'store'])->name('colaboradores.store');
    Route::put('/colaboradores/{id}', [ColaboradorController::class, 'update'])->name('colaboradores.update');
    Route::delete('/colaboradores/{id}', [ColaboradorController::class, 'destroy'])->name('colaboradores.destroy');

    Route::get('/colaboradores/demitidos', [ColaboradorController::class, 'demitidos'])
        ->name('colaboradores.demitidos');

     Route::get('/colaboradores/contratados', [ColaboradorController::class, 'contratados'])
        ->name('colaboradores.contratados');


    // Perfil do usuário
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rotas de autenticação (login, registro, etc.)
require __DIR__ . '/auth.php';
