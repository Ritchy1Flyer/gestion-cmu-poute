<?php

use App\Http\Controllers\Adherents\AdherentPrincipalController;
use App\Http\Controllers\Adherents\BeneficiaireController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Carnet\CarnetController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Paiement\CotisationController;
use App\Http\Controllers\Prestations\AttestationSoinsController;
use Illuminate\Support\Facades\Route;

//Authentification
Route::get('/', [AuthController::class, 'show'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes CRUD Utilisateurs niveau admin
Route::resource('users', AdminController::class);
Route::post('/admin/users/search', [AdminController::class, 'search'])->name('admin.users.search');

//route CRUD Carnet
Route::resource('carnet', CarnetController::class)->except('create', 'store', 'edit', 'update', 'destroy');
//route CRUD A.principal
Route::resource('adherants', AdherentPrincipalController::class);
//route CRUD Beneficiaires 
Route::resource('beneficiaires', BeneficiaireController::class);
//Gestion des cotisations niveau gerant
Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisation.index');
Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisation.store');
Route::get('/cotisations/{adherent}', [CotisationController::class, 'show'])->name('cotisations.show');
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

// Routes API pour les interactions AJAX
// Route::prefix('api')->name('api.')->group(function () {

// API Carnets
// Route::prefix('carnets')->name('carnets.')->group(function () {
//     Route::get('/search', [CarnetController::class, 'apiSearch'])->name('search');
//     Route::get('/stats', [CarnetController::class, 'apiStats'])->name('stats');
//     Route::get('/{id}/details', [CarnetController::class, 'apiDetails'])->name('details');
// });

// API Adhérents
Route::prefix('adherents')->name('adherents.')->group(function () {
    Route::get('/search', [AdherentPrincipalController::class, 'apiSearch'])->name('search');
    Route::get('/without-carnet', [AdherentPrincipalController::class, 'withoutCarnet'])->name('without.carnet');
});

// API Attestations
Route::prefix('attestations')->name('attestations.')->group(function () {
    Route::get('/search', [AttestationSoinsController::class, 'apiSearch'])->name('search');
    Route::get('/stats', [AttestationSoinsController::class, 'apiStats'])->name('stats');
});
//});

Route::prefix('carnets')->name('carnet.')->group(function () {

    // Routes CRUD principales
    Route::get('/', [CarnetController::class, 'index'])->name('index');
    Route::get('/create', [CarnetController::class, 'create'])->name('create');
    Route::post('/store', [CarnetController::class, 'store'])->name('store');
    Route::get('/{id}', [CarnetController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [CarnetController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CarnetController::class, 'update'])->name('update');
    Route::delete('/{id}', [CarnetController::class, 'destroy'])->name('destroy');

    // Routes AJAX pour recherche et filtrage
    Route::post('/search', [CarnetController::class, 'search'])->name('search');
    Route::post('/filter', [CarnetController::class, 'filter'])->name('filter');
    Route::get('/search/suggestions', [CarnetController::class, 'searchSuggestions'])->name('search.suggestions');

    // Routes pour les informations détaillées
    Route::get('/{id}/principal-info', [CarnetController::class, 'principalInfo'])->name('principal.info');
    Route::get('/{id}/beneficiaires', [CarnetController::class, 'beneficiaires'])->name('beneficiaires');
    Route::get('/{id}/beneficiaires/count', [CarnetController::class, 'beneficiairesCount'])->name('beneficiaires.count');

    // Routes d'export
    Route::post('/export', [CarnetController::class, 'export'])->name('export');
    Route::get('/export/pdf', [CarnetController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/excel', [CarnetController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/csv', [CarnetController::class, 'exportCsv'])->name('export.csv');

    // Routes pour les statistiques
    Route::get('/stats/dashboard', [CarnetController::class, 'dashboardStats'])->name('stats.dashboard');
    Route::get('/stats/expiring', [CarnetController::class, 'expiringCarnets'])->name('stats.expiring');
    Route::get('/stats/monthly', [CarnetController::class, 'monthlyStats'])->name('stats.monthly');

    // Routes pour les actions en lot
    Route::post('/bulk/delete', [CarnetController::class, 'bulkDelete'])->name('bulk.delete');
    Route::post('/bulk/extend', [CarnetController::class, 'bulkExtend'])->name('bulk.extend');
    Route::post('/bulk/export', [CarnetController::class, 'bulkExport'])->name('bulk.export');

    // Routes pour la gestion des statuts
    Route::patch('/{id}/status', [CarnetController::class, 'updateStatus'])->name('update.status');
    Route::patch('/{id}/extend', [CarnetController::class, 'extendExpiration'])->name('extend');
    Route::patch('/{id}/suspend', [CarnetController::class, 'suspend'])->name('suspend');
    Route::patch('/{id}/activate', [CarnetController::class, 'activate'])->name('activate');

    // Routes pour l'impression
    Route::get('/{id}/print', [CarnetController::class, 'print'])->name('print');
    Route::get('/{id}/print/preview', [CarnetController::class, 'printPreview'])->name('print.preview');
    Route::post('/print/multiple', [CarnetController::class, 'printMultiple'])->name('print.multiple');

    // Routes pour les notifications
    Route::post('/{id}/notify-expiration', [CarnetController::class, 'notifyExpiration'])->name('notify.expiration');
    Route::post('/notify-all-expiring', [CarnetController::class, 'notifyAllExpiring'])->name('notify.all.expiring');

    // Routes pour l'historique
    Route::get('/{id}/history', [CarnetController::class, 'history'])->name('history');
    Route::get('/{id}/activities', [CarnetController::class, 'activities'])->name('activities');

    // Routes pour la validation
    Route::post('/validate-numero', [CarnetController::class, 'validateNumero'])->name('validate.numero');
    Route::get('/check-availability', [CarnetController::class, 'checkAvailability'])->name('check.availability');

    // Routes pour les rapports
    Route::get('/reports/summary', [CarnetController::class, 'reportSummary'])->name('reports.summary');
    Route::get('/reports/detailed', [CarnetController::class, 'reportDetailed'])->name('reports.detailed');
    Route::post('/reports/custom', [CarnetController::class, 'customReport'])->name('reports.custom');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
