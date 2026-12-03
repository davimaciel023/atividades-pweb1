<?php

use App\Http\Controllers\PaginaController;
use App\Http\Controllers\QuartoController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');

Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::redirect('/inicio', '/');

Route::get('/quartos', [QuartoController::class, 'index'])->name('quartos.index');
Route::get('/quartos/create', [QuartoController::class, 'create'])->name('quartos.create');
Route::post('/quartos', [QuartoController::class, 'store'])->name('quartos.store');
Route::get('/quartos/{id}', [QuartoController::class, 'show'])->whereNumber('id')->name('quartos.show');

Route::resource('reservas', ReservaController::class);

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::fallback(function () {
    return response('Essa página não existe no sistema da Pousada.', 404);
});
