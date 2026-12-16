<?php

use App\Http\Controllers\Admin\AlerteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\HistoriqueController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\TachesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes DayFlow - Laravel Inertia Vue
|--------------------------------------------------------------------------
|
| Routes migrées depuis l'application PHP originale dayflow/
|
*/

// Routes publiques (non authentifiées)
Route::get('/connexion', [LoginController::class, 'show'])->name('login');
Route::post('/connexion', [LoginController::class, 'store'])->name('login.store');
Route::get('/inscription', [RegisterController::class, 'show'])->name('register');
Route::post('/inscription', [RegisterController::class, 'store'])->name('register.store');

// Routes utilisateur (authentifié)
Route::middleware(['auth'])->group(function () {
    // Dashboard utilisateur
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user', [UserDashboardController::class, 'index'])->name('user.dashboard.legacy');
    
    // Gestion des tâches
    Route::get('/taches', [TachesController::class, 'index'])->name('user.taches');
    Route::post('/taches', [TachesController::class, 'store'])->name('user.taches.store');
    Route::put('/taches/{id}', [TachesController::class, 'update'])->name('user.taches.update');
    Route::delete('/taches/{id}', [TachesController::class, 'destroy'])->name('user.taches.destroy');
    
    // Historique
    Route::get('/historique', [HistoriqueController::class, 'index'])->name('user.historique');
    
    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/mot-de-passe', [ProfilController::class, 'changePassword'])->name('profil.password');
    Route::post('/profil/test-notification', [ProfilController::class, 'testNotification'])->name('profil.test');
    
    // Notifications (cloche)
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/api/notifications/lire', [NotificationController::class, 'markAllRead'])->name('notifications.read');

    // Déconnexion
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Routes administrateur (authentifié + rôle admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/alertes', [AlerteController::class, 'index'])->name('admin.alertes');
    Route::post('/admin/alertes', [AlerteController::class, 'store'])->name('admin.alertes.store');
    Route::post('/admin/alertes/relancer', [AlerteController::class, 'retry'])->name('admin.alertes.retry');
    Route::post('/admin/utilisateurs', [UtilisateurController::class, 'store'])->name('admin.utilisateurs.store');
    Route::delete('/admin/utilisateurs/{id}', [UtilisateurController::class, 'destroy'])->name('admin.utilisateurs.destroy');
});

// Route par défaut - redirection vers le dashboard selon le rôle
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Page de déconnexion (redirection vers connexion avec message)
Route::get('/logout', function () {
    auth()->logout();
    return redirect()->route('login')->with('success', 'Vous avez été déconnecté. À bientôt !');
})->name('logout.get');
