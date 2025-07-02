<?php

use App\Http\Controllers\Adherents\AdherentPrincipalController;
use App\Http\Controllers\Adherents\BeneficiaireController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Carnet\CarnetController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Paiement\CotisationController;
use Illuminate\Support\Facades\Route;

//Authentification
Route::get('/', [AuthController::class, 'show'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes CRUD Utilisateurs
Route::resource('users', AdminController::class);
Route::post('/admin/users/search', [AdminController::class, 'search'])->name('admin.users.search');

//route CRUD Carnet
Route::resource('carnet', CarnetController::class)->except('create', 'store', 'edit', 'update', 'destroy');
//route CRUD A.principal
Route::resource('adherants', AdherentPrincipalController::class);
//route CRUD Beneficiaires 
Route::resource('beneficiaires', BeneficiaireController::class);
//Gestion des cotisations 
Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisation.index');
Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisation.store');




Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
