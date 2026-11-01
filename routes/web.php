<?php

use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SellerProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RequestsController;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConversationsController;

//------------------------------------------- Routes pour element "statique" -------------------------------------------
Route::get('/', [PageController::class, 'index'])
    ->name('home');
Route::get('/conditions-utilisation', [PageController::class, 'condition'])
    ->name('terms');
Route::get('/qui-sommes-nous', [PageController::class, 'about'])
    ->name('about');

//---------------------------------------------- Routes pour les articles ----------------------------------------------
Route::get('/annonces', [ArticlesController::class, 'index'])
    ->name('articles.index');
Route::get('/annonces/creer', [ArticlesController::class, 'create'])
    ->middleware('auth')
    ->name('articles.create');
Route::post('/annonces', [ArticlesController::class, 'store'])
    ->middleware(['auth', 'throttle:write'])
    ->name('articles.store');
Route::get('/annonces/{article}/editer', [ArticlesController::class, 'edit'])
    ->middleware('auth')
    ->whereUuid('article')
    ->name('articles.edit');
Route::put('/annonces/{article}', [ArticlesController::class, 'update'])
    ->middleware(['auth', 'throttle:write'])
    ->whereUuid('article')
    ->name('articles.update');
Route::get('/annonces/{article}', [ArticlesController::class, 'details'])
    ->whereUuid('article')
    ->name('articles.show');
Route::delete('/annonces/{article}', [ArticlesController::class, 'destroy'])
    ->middleware(['auth', 'throttle:write'])
    ->whereUuid('article')
    ->name('articles.destroy');
Route::get('/recherche', [ArticlesController::class, 'search'])->name('search');

//---------------------------------------------- Routes pour les demandes ----------------------------------------------
Route::get('/demandes', [RequestsController::class, 'index'])
    ->name('requests.index');
Route::get('/demandes/creer', [RequestsController::class, 'create'])
    ->middleware('auth')
    ->name('requests.create');
Route::post('/demandes', [RequestsController::class, 'store'])
    ->middleware(['auth', 'throttle:write'])
    ->name('requests.store');
Route::get('/demandes/{demande}/editer', [RequestsController::class, 'edit'])
    ->middleware('auth')
    ->whereUuid('demande')
    ->name('requests.edit');
Route::put('/demandes/{demande}', [RequestsController::class, 'update'])
    ->middleware(['auth', 'throttle:write'])
    ->whereUuid('demande')
    ->name('requests.update');
Route::delete('/demandes/{demande}', [RequestsController::class, 'destroy'])
    ->middleware(['auth', 'throttle:write'])
    ->whereUuid('demande')
    ->name('requests.destroy');

//-------------------------------------------- Routes pour les utilisateurs --------------------------------------------
Route::get('/connexion', [AuthenticatedSessionController::class, 'create'])
    ->name('login');
Route::post('/connexion', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:auth')
    ->name('login.store');
Route::get('/inscription', [RegisteredUserController::class, 'create'])
    ->name('register');
Route::post('/inscription', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:auth')
    ->name('register.store');
Route::post('/deconnexion', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
Route::get('/mot-de-passe-oublie', [ForgotPasswordController::class, 'create'])
    ->name('password.request');
Route::post('/mot-de-passe-oublie', [PasswordResetLinkController::class, 'store'])
    ->middleware([RedirectIfAuthenticated::class, ThrottleRequests::class.':3,1'])
    ->name('password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');
Route::post('/reinitialiser-mot-de-passe', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');
Route::delete('/compte', [ProfileController::class, 'destroy'])
    ->middleware(['auth', 'throttle:write'])
    ->name('profile.destroy');

//----------------------------------------- Routes pour la gestion utilisateur -----------------------------------------
Route::get('/tableau-de-bord', [DashboardController::class, 'buyer'])
    ->middleware('auth')
    ->name('dashboard.buyer');
Route::get('/tableau-de-bord/vendeur', [DashboardController::class, 'seller'])
    ->middleware('auth')
    ->name('dashboard.seller');
Route::get('/profil-vendeur/{user}', [SellerProfileController::class, 'show'])
    ->whereUuid('user')
    ->name('seller');

//--------------------------------------- Routes pour la messagerie/conversation ---------------------------------------
Route::get('/messages/{conversation}', [ConversationsController::class, 'show'])
    ->middleware('auth')
    ->whereUuid('conversation')
    ->name('conversations.show');
Route::post('/messages/{conversation}', [ConversationsController::class, 'reply'])
    ->middleware(['auth', 'throttle:message'])
    ->whereUuid('conversation')
    ->name('conversations.reply');
Route::post('/annonces/{article}/contacter', [ConversationsController::class, 'contact'])
    ->middleware(['auth', 'throttle:message'])
    ->whereUuid('article')
    ->name('articles.contact');
Route::post('/demandes/{demande}/contacter', [ConversationsController::class, 'contactRequest'])
    ->middleware(['auth', 'throttle:message'])
    ->whereUuid('demande')
    ->name('requests.contact');
