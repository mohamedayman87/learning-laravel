<?php

use App\Http\Controllers\Auth\RegisterationController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/Ideas', [IdeaController::class, 'index']);
    Route::get('/Ideas/create', [IdeaController::class, 'create']);
    Route::get('/Ideas/clear', [IdeaController::class, 'clear']);
    Route::get('/Ideas/{idea}', [IdeaController::class, 'show']);
    Route::get('/Ideas/{idea}/edit', [IdeaController::class, 'edit']);
    Route::patch('/Ideas/{idea}', [IdeaController::class, 'update']);
    Route::delete('/Ideas/{idea}', [IdeaController::class, 'destroy']);
    Route::post('/Ideas', [IdeaController::class, 'store']);
    Route::delete('/logout', [SessionController::class, 'destroy']);
});


Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterationController::class, 'create']);
    Route::post('/register', [RegisterationController::class, 'store']);


    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});




