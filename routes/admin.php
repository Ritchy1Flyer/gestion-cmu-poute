<?php

use App\Http\Controllers\Admin\MedicamentsController;
use App\Http\Controllers\Admin\PasswordResetRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Password;

Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/accueil', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/verify', [UserController::class, 'verify'])->name('users.verify');

    Route::get('password-requests', [PasswordResetRequestController::class, 'index'])
        ->name('password-requests.index');
    Route::get('password-requests/{passwordRequest}', [PasswordResetRequestController::class, 'show'])
        ->name('password-requests.show');
    Route::post('password-requests/{passwordRequest}/process', [PasswordResetRequestController::class, 'process'])
        ->name('password-requests.process');
    // Route::post('/admin/users/search', [UserController::class, 'search'])->name('admin.users.search');

    // Gestion des médicaments
    Route::get('/admin/medications/download-template', [MedicamentsController::class, 'downloadTemplate'])->name('medications.download-template');
    Route::resource('medications', MedicamentsController::class);
    Route::get('medications-import', [MedicamentsController::class, 'import'])->name('medications.import');
    Route::post('medications-import', [MedicamentsController::class, 'processImport'])->name('medications.process-import');
});
