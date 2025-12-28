<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\EmergencyInterventionController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ChatbotController;

use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\SensibilisationController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UsersListTaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//home page
Route::get('/home', function () {
    return view('welcome');
})->name('home');
//redirect to the home page named welcome
Route::get('/', function () {
    return view('welcome');
})->name('home');

/* This code block defines the authentication routes for the application. It specifies that the
`LoginController` should handle the login and logout routes, and the `RegisterController` should
handle the registration routes. The `guest` middleware is used to ensure that only non-authenticated
users can access the login and registration pages. The `name` method is used to give a name to each
route, which can be used to generate URLs or redirect to specific pages. Finally, the `logout` route
is defined separately as a `POST` request to the `LoginController`'s `logout` method. */
// Authentication routes
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login');

    // Registration Routes
    //when the user register its auto redirect to the login page to see his role
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');
});
// Logout Route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* This code block defines a group of routes that require authentication. The
`Route::middleware('auth')` method specifies that the routes in the group can only be accessed by
authenticated users. The group includes several resource routes for controllers such as
`UserController`, `SiteController`... Additionally, there are three PDF routes for generating PDF files for
risks, projets, and a global PDF. */
Route::middleware(['auth'])->group(function () {
    // Routes that require authentication
    Route::resource('users', UserController::class);
    Route::resource('sites', SiteController::class);
    Route::resource('projets', ProjetController::class);
    Route::get('/risks/pdf', [RiskController::class, 'exportPDF'])->name('risks.pdf');
    Route::resource('risks', RiskController::class);
    Route::resource('incidents', IncidentController::class);
    Route::resource('emergencies', EmergencyController::class);
    Route::get('/emergencies/{emergency}/intervention', [EmergencyInterventionController::class, 'create'])->name('interventions.create');

    Route::get('/dashboard/pdf', [DashboardController::class, 'exportPDF'])->name('dashboard.export');
    Route::resource('analyses', AnalysisController::class);

    Route::post('/analyses', [\App\Http\Controllers\AnalysisController::class, 'store'])->name('analyses.store');

Route::patch('/analyses/{analysis}/validate', [AnalysisController::class, 'validateAnalysis'])->name('analyses.validate');


    Route::resource('documents', DocumentController::class);
    // Route::resource('tasks', TaskController::class);
    Route::resource('users_lists', UsersListTaskController::class);
    Route::resource('sensibilisations', SensibilisationController::class);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sites/dashboard', [SiteController::class, 'dashboard'])->name('sites.dashboard');
    Route::get('/sites', [SiteController::class, 'index'])->name('sites.index');
    Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
    // Route::resource('tasks', TaskController::class);
    // Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    // Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    // Création d'une recommandation liée à une analyse
Route::get('/analyses/{analysis}/recommendations/create', [RecommendationController::class, 'create'])->name('recommendations.create');

// Enregistrement d'une recommandation
Route::post('/recommendations', [RecommendationController::class, 'store'])->name('recommendations.store');

// Mise à jour du statut d’une recommandation (depuis un bouton ou dropdown)
Route::patch('/recommendations/{recommendation}/status', [RecommendationController::class, 'updateStatus'])->name('recommendations.updateStatus');




Route::post('/emergencies/intervention', [EmergencyInterventionController::class, 'store'])->name('interventions.store');

Route::get('/interventions/emergency/{emergency_id}', [EmergencyInterventionController::class, 'showByEmergency'])->name('interventions.byEmergency');


    Route::get('/emergencies/pdf', [EmergencyController::class, 'exportPDF'])->name('emergencies.pdf');
    Route::get('/projets/{id}/assign-emergencies', [ProjetController::class, 'showUrgenceAssignment'])->name('projets.assignEmergencies');
Route::post('/projets/{id}/assign-emergencies', [ProjetController::class, 'assignEmergencies'])->name('projets.assignEmergencies.store');
Route::get('/emergencies/{id}/follow-up', [EmergencyController::class, 'followUp'])->name('emergencies.followup');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');





Route::get('/emergencies/{id}/intervention', [EmergencyInterventionController::class, 'show'])->name('emergencies.intervention');
Route::post('/emergencies/intervention', [EmergencyInterventionController::class, 'store'])->name('interventions.store');





    // PDF routes

    Route::get('/emergencies/{emergency}/followup', [EmergencyFollowUpController::class, 'show'])->name('emergencies.followup');

Route::get('/emergencies', [EmergencyController::class, 'index'])->name('emergencies.index');
Route::post('/emergencies', [EmergencyController::class, 'store'])->name('emergencies.store');
    // Route::get('risks-pdf', [RiskController::class, 'pdf']);
    Route::get('projets-pdf', [ProjetController::class, 'pdf']);
    Route::get('pdf_Globale', [ProjetController::class, 'Global_Pdf']);
    Route::get('/api/sites/{id}', [SiteController::class, 'showAjax']);

    Route::get('/sites', [SiteController::class, 'index'])->name('sites.index');
Route::get('/sites/{site}', [SiteController::class, 'show'])->name('sites.show');

Route::get('/sites/{id}/details', [\App\Http\Controllers\SiteController::class, 'ajaxDetails']);

    Route::get('/dashboard-test', function () {
        return "Dashboard test ok";
    });

    // Routes Chatbot IA
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::get('/chatbot/suggestions', [ChatbotController::class, 'getSuggestions'])->name('chatbot.suggestions');

});



Auth::routes();
