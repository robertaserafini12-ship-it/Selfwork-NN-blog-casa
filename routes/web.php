<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('articles.index');
});

// Storia del sito
Route::get('/storia', function () {
    return view('story');
})->name('story');

// Login, Registrazione & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Articoli protetti per creazione, modifica ed eliminazione
Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
});

// Articoli pubblici (solo elenco e dettaglio)
Route::resource('articles', ArticleController::class)->only(['index', 'show']);

// Tag e Contatti
Route::resource('tags', TagController::class)->only(['index', 'create', 'store']);

Route::get('/contatti', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contatti', [ContactController::class, 'store'])->name('contacts.store');