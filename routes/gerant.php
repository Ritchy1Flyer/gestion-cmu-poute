<?php

use App\Http\Controllers\Carnet\CarnetController;
use App\Http\Controllers\Gerant\GerantAdherantController;
use App\Http\Controllers\Gerant\GerantBeneficiaireController;
use App\Http\Controllers\Gerant\GerantMedicamentsController;
use App\Http\Controllers\Paiement\CotisationController;
use Illuminate\Support\Facades\Route;

Route::name('gerant.')->group(function () {
    //***Medicaments****/
    Route::get('/gerant/medicaments', [GerantMedicamentsController::class, 'index'])->name('medicaments.index');
    //******Beneficiare**********/
    Route::get('/beneficiaires', [GerantBeneficiaireController::class, 'index'])->name('beneficiaires.index');
    Route::post('/beneficiaires', [GerantBeneficiaireController::class, 'index'])->name('beneficiaires.store');
    //******Adherants********/
    Route::resource('adherants', GerantAdherantController::class);

    //*********Cotisations********** 
    Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisation.index');
    Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisation.store');
    Route::get('/cotisations/{adherent}', [CotisationController::class, 'show'])->name('cotisations.show');
});

Route::prefix('carnets')->name('carnet.')->group(function () {
    // Routes CRUD principales
    Route::get('/', [CarnetController::class, 'index'])->name('index');
    Route::get('/{id}', [CarnetController::class, 'show'])->name('show');
    Route::get('showbeneficiaire/{id}', [CarnetController::class, 'showbeneficiaire'])->name('info.beneficiaire');
});
