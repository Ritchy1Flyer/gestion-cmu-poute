<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Beneficiaire\BeneficiaireDashboardController;
use App\Http\Controllers\Beneficiaire\BeneficiairePharmacieController;
use App\Http\Controllers\Beneficiaire\BeneficiaireDocumentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Paiement\CotisationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.home'); // Vue resources/views/welcome.blade.php
})->name('home');

//Authentification
Route::get('/login', [AuthController::class, 'show'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil utilisateur
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

Route::get('dashdoard', [DashboardController::class, 'index'])->name('dashboard');

// Mot de passe oublié - Utiliser notre contrôleur personnalisé
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');


// Route de suppression de cotisation
Route::delete('/cotisations/{cotisation}', [CotisationController::class, 'destroy'])->name('cotisations.destroy');

//..........................................................................................................
//**************Beneficiare*********************///
Route::get('/accueil-beneficiaire', [BeneficiaireDashboardController::class, 'index'])->name('accueil.beneficiaire');
Route::get('/infos-cmu', [BeneficiaireDashboardController::class, 'info_cmu'])->name('info_cmu.beneficiaire');

// Ajoutez ces routes pour les beneficiaires
//Route::middleware(['auth'])->group(function () {
Route::prefix('mes-demandes-pharmacie')->name('pharmacy-requests-users.')->group(function () {
    Route::get('/', [BeneficiairePharmacieController::class, 'index'])->name('index');
    Route::get('/nouvelle', [BeneficiairePharmacieController::class, 'create'])->name('create');
    Route::get('/{pharmacyRequest}', [BeneficiairePharmacieController::class, 'show'])->name('show');
});
//});
// Ajoutez ces routes pour les beneficiaires
Route::prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [BeneficiaireDocumentController::class, 'index'])->name('index');
    Route::get('/{document}', [BeneficiaireDocumentController::class, 'show'])->name('show');
});
//**************************************************************************************************************/

require __DIR__ . '/admin.php';

require __DIR__ . '/gerant.php';
