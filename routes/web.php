<?php

use App\Http\Controllers\AiPlaygroundController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ai', [AiPlaygroundController::class, 'index'])->name('ai.index');
Route::post('/ai/ask', [AiPlaygroundController::class, 'ask'])->name('ai.ask');
