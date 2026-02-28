<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'home']);

Route::get('/sobre', [SiteController::class, 'sobre']);

Route::get('/produtos', [SiteController::class, 'produtos']);

Route::get('/contato', [SiteController::class, 'contato']);

// rotas com parâmetro
Route::get('/usuario/{nome}', [SiteController::class, 'usuario']);

Route::get('/produto/{id}', [SiteController::class, 'produto']);