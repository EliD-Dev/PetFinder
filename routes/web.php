<?php

use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| PetFinder - Système de Sauvetage et d'Adoption
|
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/recherche', [\App\Http\Controllers\SearchController::class, 'search'])->name('global.search');

// Animals - public
Route::prefix('animaux')->name('animals.')->group(function () {
    Route::get('/', [AnimalController::class, 'index'])->name('index');
    Route::get('/adoption', [AnimalController::class, 'adoptable'])->name('adoptable');
    Route::get('/perdus', [AnimalController::class, 'lost'])->name('lost');
    Route::get('/nouveau', [AnimalController::class, 'create'])->name('create')->middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified']);
    Route::get('/{animal:slug}', [AnimalController::class, 'show'])->name('show');
});

// Reports - public (specific routes first, then wildcard)
Route::prefix('signalements')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/perdus', [ReportController::class, 'lost'])->name('lost');
    Route::get('/trouves', [ReportController::class, 'found'])->name('found');

    // Authenticated routes for report creation MUST be before /{report}
    Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
        Route::get('/nouveau', [ReportController::class, 'create'])->name('create');
        Route::post('/', [ReportController::class, 'store'])->name('store');
        Route::get('/{report}/modifier', [ReportController::class, 'edit'])->name('edit');
        Route::put('/{report}', [ReportController::class, 'update'])->name('update');
        Route::post('/{report}/resolu', [ReportController::class, 'resolve'])->name('resolve');
        Route::delete('/{report}', [ReportController::class, 'destroy'])->name('destroy');
        Route::delete('/{report}/photo/{index}', [ReportController::class, 'deletePhoto'])->name('delete-photo');
    });

    // This MUST be last because {report} is a wildcard
    Route::get('/{report}', [ReportController::class, 'show'])->name('show');
});

// API for map
Route::get('/api/reports/map', [ReportController::class, 'mapData'])->name('api.reports.map');

// Authenticated routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {

    // Animals management
    Route::prefix('animaux')->name('animals.')->group(function () {
        Route::post('/', [AnimalController::class, 'store'])->name('store');
        Route::get('/{animal:slug}/modifier', [AnimalController::class, 'edit'])->name('edit');
        Route::put('/{animal:slug}', [AnimalController::class, 'update'])->name('update');
        Route::delete('/{animal:slug}', [AnimalController::class, 'destroy'])->name('destroy');
    });

    // Adoptions
    Route::prefix('adoptions')->name('adoptions.')->group(function () {
        Route::get('/', [AdoptionController::class, 'index'])->name('index');
        Route::get('/mes-demandes', [AdoptionController::class, 'myRequests'])->name('my-requests');
        Route::get('/demande/{animal:slug}', [AdoptionController::class, 'create'])->name('create');
        Route::post('/demande/{animal:slug}', [AdoptionController::class, 'store'])->name('store');
        Route::get('/{adoptionRequest}', [AdoptionController::class, 'show'])->name('show');
        Route::post('/{adoptionRequest}/approuver', [AdoptionController::class, 'approve'])->name('approve');
        Route::post('/{adoptionRequest}/refuser', [AdoptionController::class, 'reject'])->name('reject');
        Route::post('/{adoptionRequest}/annuler', [AdoptionController::class, 'cancel'])->name('cancel');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profil', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/dashboard/profil', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::get('/dashboard/profil/supprimer-avatar', [DashboardController::class, 'deleteAvatar'])->name('dashboard.avatar.delete');
    Route::get('/dashboard/signalements', [DashboardController::class, 'signalements'])->name('dashboard.signalements');
    Route::get('/dashboard/adoptions', [DashboardController::class, 'adoptions'])->name('dashboard.adoptions');
    Route::get('/dashboard/mes-animaux', [DashboardController::class, 'myAnimals'])->name('dashboard.my-animals');
    Route::get('/dashboard/demandes-recues', [DashboardController::class, 'receivedRequests'])->name('dashboard.received-requests');

    // Admin routes
    Route::middleware(['admin'])->prefix('dashboard/admin')->name('admin.')->group(function () {
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/utilisateurs/{user}', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/utilisateurs/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/utilisateurs/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    });

    // Notifications API
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
    });
});

