<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WorkerServiceController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Route publique Home
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/about', function () {
    return view('AboutUs');
})->name('about');


// Routes qui nécessitent authentification
Route::middleware(['auth'])->group(function () {

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard général (tu peux rediriger vers dashboard spécifique selon rôle dans le contrôleur)
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Routes Worker
    Route::prefix('worker')->group(function () {
        Route::get('/dashboard', [WorkerController::class, 'dashboard'])->name('worker.dashboard');
        Route::resource('services', WorkerServiceController::class);
        Route::get('/bookings', [WorkerController::class, 'bookings'])->name('worker.bookings');
    });

    // Routes Client
    Route::prefix('client')->group(function () {
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
        Route::get('/browse', [ClientController::class, 'browse'])->name('client.browse');
        Route::post('/book/{id}', [ClientController::class, 'book'])->name('client.book');
        Route::post('/review/{id}', [ClientController::class, 'review'])->name('client.review');
    });

    // Routes Admin
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/services', [AdminController::class, 'manageServices'])->name('admin.services');
        Route::post('/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
        Route::delete('/services/{id}', [AdminController::class, 'destroy'])->name('admin.services.destroy');
        
    });
});

// Auth routes (login, register, password reset...)
require __DIR__.'/auth.php';
