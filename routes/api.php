<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BridgeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\HojaController;
use App\Http\Controllers\PiezaController;
use App\Http\Controllers\CutListController;

Route::get('/bridge/pendiente', [BridgeController::class, 'pendiente'])
    ->name('bridge.pendiente');

Route::post('/bridge/resultado', [BridgeController::class, 'resultado'])
    ->name('bridge.resultado');





// CutList privado usa sesión web/CSRF en routes/web.php.
