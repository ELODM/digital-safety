<?php

use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PassportController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SensibilisationController;
use App\Http\Controllers\UsersListTaskController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\APIAuthController;







// Authentification API pour mobile
Route::post('/login-mobile', [APIAuthController::class, 'login']);
Route::middleware('auth:api')->get('/userinfo', [APIAuthController::class, 'userinfo']);

// Authentification classique si nécessaire
Route::post('login', [PassportController::class, 'login']);
Route::post('register', [PassportController::class, 'register']);

// Routes protégées
Route::middleware(['auth:api'])->group(function () {
    Route::resource('sites', SiteController::class)->only(['index', 'show']);
    Route::resource('projets', ProjetController::class)->only(['index', 'show']);
    Route::resource('incidents', IncidentController::class)->only(['index', 'store']);
    Route::resource('emergencies', EmergencyController::class)->only(['index', 'store']);
    Route::resource('risks', RiskController::class)->only(['index', 'store']);
    Route::resource('tasks', TaskController::class)->only(['index']);
    Route::resource('sensibilisations', SensibilisationController::class)->only(['index', 'store']);
    Route::resource('users_lists', UsersListTaskController::class)->only(['index', 'show']);
     Route::post('/emergencies', [EmergencyController::class, 'store']);
});

