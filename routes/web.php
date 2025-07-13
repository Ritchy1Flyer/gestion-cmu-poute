<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Beneficiaire\BeneficiaireDashboardController;
use App\Http\Controllers\Beneficiaire\BeneficiairePharmacieController;
use App\Http\Controllers\Beneficiaire\BeneficiaireDocumentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Exports\ExportController;
use App\Http\Controllers\Paiement\CotisationController;
use App\Http\Controllers\Prestations\AttestationSoinsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//Authentification
Route::get('/', [AuthController::class, 'show'])->name('login.show');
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



//gestion des prestattion niveau gerant
Route::get('/attestations', [AttestationSoinsController::class, 'index'])->name('attestations.index');
Route::post('/attestations', [AttestationSoinsController::class, 'store'])->name('attestations.store');
// Routes pour les attestations
Route::prefix('attestations')->name('attestations.')->group(function () {
    Route::get('/', [AttestationSoinsController::class, 'index'])->name('index');
    Route::post('/', [AttestationSoinsController::class, 'store'])->name('store');
    Route::get('/search', [AttestationSoinsController::class, 'search'])->name('search');
    Route::get('/filter', [AttestationSoinsController::class, 'filter'])->name('filter');
    Route::get('/export', [AttestationSoinsController::class, 'export'])->name('export');
    Route::get('/search-by-code', [AttestationSoinsController::class, 'searchByCode'])->name('search.code');
    Route::get('/search-by-period', [AttestationSoinsController::class, 'searchByPeriod'])->name('search.period');
    Route::get('/search-by-adherent', [AttestationSoinsController::class, 'searchByAdherent'])->name('search.adherent');
    Route::post('/sort', [AttestationSoinsController::class, 'customSort'])->name('sort');
    Route::get('/{id}', [AttestationSoinsController::class, 'show'])->name('show');
    Route::delete('/{id}', [AttestationSoinsController::class, 'destroy'])->name('destroy');
    Route::patch('/{id}/status', [AttestationSoinsController::class, 'updateStatus'])->name('update.status');

    // Routes d'impression
    Route::get('/{id}/print', [AttestationSoinsController::class, 'print'])->name('print');
    Route::get('/{id}/preview', [AttestationSoinsController::class, 'preview'])->name('preview');
    Route::get('/{id}/pdf', [AttestationSoinsController::class, 'generatePdf'])->name('generatePdf');
    Route::post('/print-multiple', [AttestationSoinsController::class, 'printMultiple'])->name('printMultiple');

    // Routes de recherche et filtrage
    Route::get('/search', [AttestationSoinsController::class, 'search'])->name('search');
    Route::post('/filter', [AttestationSoinsController::class, 'filter'])->name('filter');
    Route::get('/export', [AttestationSoinsController::class, 'export'])->name('export');

    // Routes de recherche spécialisées
    Route::get('/search/code', [AttestationSoinsController::class, 'searchByCode'])->name('search.code');
    Route::get('/search/period', [AttestationSoinsController::class, 'searchByPeriod'])->name('search.period');
    Route::get('/search/adherent', [AttestationSoinsController::class, 'searchByAdherent'])->name('search.adherent');
    Route::post('/sort', [AttestationSoinsController::class, 'customSort'])->name('sort');
});



// API Attestations
Route::prefix('attestations')->name('attestations.')->group(function () {
    Route::get('/search', [AttestationSoinsController::class, 'apiSearch'])->name('search');
    Route::get('/stats', [AttestationSoinsController::class, 'apiStats'])->name('stats');
});
//});


// Routes d'export principales
Route::prefix('exports/cotisations')->name('cotisations.export.')->group(function () {
    // Export Excel
    Route::get('/excel', [ExportController::class, 'exportCotisationsExcel'])
        ->name('excel')
        ->middleware('throttle:10,1'); // Limite à 10 exports par minute
    // Export PDF
    Route::get('/pdf', [ExportController::class, 'exportCotisationsPdf'])
        ->name('pdf')
        ->middleware('throttle:10,1');
    // Export CSV
    Route::get('/csv', [ExportController::class, 'exportCotisationsCsv'])
        ->name('csv')
        ->middleware('throttle:10,1');
    // Statistiques d'export
    Route::get('/stats', [ExportController::class, 'getExportStats'])
        ->name('stats')
        ->middleware('throttle:30,1');
    // Test de connectivité
    Route::get('/test', [ExportController::class, 'testExport'])
        ->name('test')
        ->middleware('throttle:5,1');
    // Nettoyage des fichiers temporaires
    Route::post('/cleanup', [ExportController::class, 'cleanupTempFiles'])
        ->name('cleanup')
        ->middleware('throttle:2,1');
});

// Route de suppression de cotisation
Route::delete('/cotisations/{cotisation}', [CotisationController::class, 'destroy'])->name('cotisations.destroy');

//..........................................................................................................
//**************Beneficiare*********************///
Route::get('/accueil-beneficiaire', [BeneficiaireDashboardController::class, 'index'])->name('accueil.beneficiaire');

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
//*************************************************************************************************************888 */




require __DIR__ . '/admin.php';

require __DIR__ . '/gerant.php';
