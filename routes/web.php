<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Site público (navbar + rodapé) ──────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/modelos', [SiteController::class, 'templates'])->name('templates');
Route::get('/f/{slug}', [SiteController::class, 'fill'])->name('fill');
Route::get('/f/{slug}/obrigado', [SiteController::class, 'thanks'])->name('thanks');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Área logada (sidebar + topbar, auth-gated mock) ─────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/formularios', [AppController::class, 'forms'])->name('app.forms');
    Route::get('/app/formularios/{id}', [AppController::class, 'builder'])->name('app.builder');
    Route::get('/app/formularios/{id}/respostas', [AppController::class, 'results'])->name('app.results');
    Route::get('/app/modelos', [AppController::class, 'templates'])->name('app.templates');
    Route::get('/app/contatos', [AppController::class, 'contacts'])->name('app.contacts');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
