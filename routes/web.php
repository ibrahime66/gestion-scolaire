<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ElevePortailController;
use App\Http\Controllers\EnseignantPortailController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\ParentPortailController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Middleware\RoleMiddleware;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici, vous pouvez enregistrer les routes web pour votre application.
| Ces routes sont chargées par le RouteServiceProvider dans un groupe
| qui contient le middleware 'web'. Créez quelque chose de génial !
|
*/

// Routes d'authentification par défaut de Laravel (connexion, inscription, etc.)
Auth::routes();

// Route par défaut qui redirige vers la page d'accueil (login si non connecté)
Route::get('/', function () {
    return redirect()->route('login');
});

// Tableau de bord commun, accessible à tous les utilisateurs connectés
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Routes de l'Administration : Protégées par le rôle 'admin'
// Seuls les administrateurs peuvent gérer les données de base de l'école.
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::resource('eleves', EleveController::class);
    Route::resource('enseignants', EnseignantController::class);
    Route::resource('classes', ClasseController::class);
    Route::resource('cours', CoursController::class);
    Route::resource('emplois-du-temps', EmploiDuTempsController::class); // Nouvelle route pour l'emploi du temps
});

// Routes des Enseignants : Protégées par le rôle 'enseignant'
// Les enseignants peuvent saisir des notes et des absences.
Route::middleware(['auth', RoleMiddleware::class . ':enseignant'])->group(function () {
    Route::get('/portail-enseignant', [EnseignantPortailController::class, 'index'])->name('portail-enseignant');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/absences/create', [AbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [AbsenceController::class, 'store'])->name('absences.store');
});

// Routes des Élèves : Protégées par le rôle 'eleve'
// Les élèves peuvent consulter leurs notes et informations.
Route::middleware(['auth', RoleMiddleware::class . ':eleve'])->group(function () {
    Route::get('/portail-eleve', [ElevePortailController::class, 'index'])->name('portail-eleve');
});

// Routes des Parents : Protégées par le rôle 'parent'
// Les parents peuvent consulter les informations de leurs enfants.
Route::middleware(['auth', RoleMiddleware::class . ':parent'])->group(function () {
    Route::get('/portail-parent', [ParentPortailController::class, 'index'])->name('portail-parent');
});
Route::middleware(['auth', 'role:enseignant'])->group(function () {
    Route::get('/portail-enseignant', [EnseignantPortailController::class, 'index'])->name('portail-enseignant');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
});

Route::middleware(['auth', 'role:eleve'])->group(function () {
    Route::get('/portail-eleve', [ElevePortailController::class, 'index'])->name('portail-eleve');
});
Route::middleware(['auth', 'role:parent'])->group(function () {
    Route::get('/portail-parent', [ParentPortailController::class, 'index'])->name('portail-parent');
});