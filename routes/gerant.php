<?php

use App\Http\Controllers\Carnet\CarnetController;
use App\Http\Controllers\Gerant\DocumentController;
use App\Http\Controllers\Gerant\GerantAdherantController;
use App\Http\Controllers\Gerant\GerantBeneficiaireController;
use App\Http\Controllers\Gerant\GerantDashboardController;
use App\Http\Controllers\Gerant\GerantMedicamentsController;
use App\Http\Controllers\Gerant\GerantPharmacyRequestController;
use App\Http\Controllers\Paiement\CotisationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->name('gerant.')->group(function () {

    Route::get('/dashboard', [GerantDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [GerantDashboardController::class, 'getNotifications'])->name('notifications');
    //***Medicaments****/
    Route::get('/gerant/medicaments', [GerantMedicamentsController::class, 'index'])->name('medicaments.index');
    //******Beneficiare**********/
    Route::get('/beneficiaires', [GerantBeneficiaireController::class, 'index'])->name('beneficiaires.index');
    Route::post('/beneficiaires', [GerantBeneficiaireController::class, 'store'])->name('beneficiaires.store');
    //******Adherants********/
    Route::resource('adherants', GerantAdherantController::class);

    //*********Cotisations********** 
    Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisation.index');
    Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisation.store');
    Route::get('/cotisations/{adherent}', [CotisationController::class, 'show'])->name('cotisations.show');

    //*************Medicaments************************
    // Route::get('/pharmacy-requests', [GerantPharmacyRequestController::class, 'index'])->name('pharmacy-requests.index');
    // Route::get('/pharmacy-requests/{id}', [GerantPharmacyRequestController::class, 'show'])->name('pharmacy-requests.show');
    // Route::patch('/pharmacy-requests/{id}', [GerantPharmacyRequestController::class, 'updateStatus'])->name('pharmacy-requests.update-status');
    // Route::patch('/pharmacy-requests/{requestId}/medication/{medicationId}', [GerantPharmacyRequestController::class, 'updateMedicationStatus'])->name('pharmacy-requests.update-medication-status');
    Route::get('/pharmacy-requests', [GerantPharmacyRequestController::class, 'index'])->name('pharmacy-requests.index');
    Route::get('/pharmacy-requests/{pharmacyRequest}', [GerantPharmacyRequestController::class, 'show'])->name('pharmacy-requests.show');
    Route::patch('/pharmacy-requests/{pharmacyRequest}/medications/{medicationId}', [GerantPharmacyRequestController::class, 'updateMedicationStatus'])->name('pharmacy-requests.update-medication-status');
    Route::post('/pharmacy-requests/{pharmacyRequest}/approve-all', [GerantPharmacyRequestController::class, 'approveAll'])->name('pharmacy-requests.approve-all');
    Route::post('/pharmacy-requests/{pharmacyRequest}/reject-all', [GerantPharmacyRequestController::class, 'rejectAll'])->name('pharmacy-requests.reject-all');
    Route::get('/pharmacy-requests-notifications', [GerantPharmacyRequestController::class, 'getNotifications'])->name('pharmacy-requests.notifications');

    Route::post('/document', [DocumentController::class, 'store'])->name('document.store');
    Route::get('prestaions/',  [DocumentController::class, 'index'])->name('prestation.index');
    Route::get('prestaions/create',  [DocumentController::class, 'create'])->name('prestation.create');
    Route::get('/documents/{document}/edit',  [DocumentController::class, 'edit'])->name('prestation.edit');



    //*****************Documents*********************** */
    Route::get('/document/{document}/pdf', [DocumentController::class, 'show'])
        ->name('prestation.pdf');
    Route::get('/rapports', [DocumentController::class, 'rapports'])->name('rapport.index');
});

Route::middleware(['auth'])->prefix('carnets')->name('carnet.')->group(function () {
    // Routes CRUD principales
    Route::get('/', [CarnetController::class, 'index'])->name('index');
    Route::get('/{id}', [CarnetController::class, 'show'])->name('show');
    Route::get('showbeneficiaire/{id}', [CarnetController::class, 'showbeneficiaire'])->name('info.beneficiaire');
});
