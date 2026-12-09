<?php

use App\Http\Controllers\ExpenseImportanceController;
use App\Http\Controllers\FinancialDocumentController;
use App\Http\Controllers\FinancialObligationController;
use App\Http\Controllers\FinancialReconciliationController;
use App\Http\Controllers\FinancialStatementImportController;
use App\Http\Controllers\MonthlyReportController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [FinancialObligationController::class, 'index'])->name('dashboard');
    Route::post('financial-obligations', [FinancialObligationController::class, 'store'])->name('financial-obligations.store');
    Route::put('financial-obligations/{obligation}', [FinancialObligationController::class, 'update'])->name('financial-obligations.update');
    Route::patch('compromissos/{commitment}/importancia', [ExpenseImportanceController::class, 'update'])->name('commitments.importance');
    Route::get('mensal', [MonthlyReportController::class, 'index'])->name('monthly.index');
    Route::post('obrigacoes/{obligation}/conciliar', [FinancialReconciliationController::class, 'store'])->name('obligations.reconcile');
    Route::get('documentos', [FinancialDocumentController::class, 'index'])->name('documents.index');
    Route::post('documentos', [FinancialDocumentController::class, 'store'])->name('documents.store');
    Route::get('documentos/{document}', [FinancialDocumentController::class, 'show'])->name('documents.show');
    Route::get('documentos/{document}/arquivo', [FinancialDocumentController::class, 'download'])->name('documents.download');
    Route::post('documentos/{document}/revisao', [FinancialDocumentController::class, 'review'])->name('documents.review');
    Route::post('documentos/{document}/reprocessar', [FinancialDocumentController::class, 'retry'])->name('documents.retry');
    Route::post('documentos/{document}/extrato', [FinancialStatementImportController::class, 'store'])->name('documents.statement.store');
    Route::post('documentos/{document}/extrato/conta', [FinancialStatementImportController::class, 'storeAccount'])->name('documents.statement.account');
});

require __DIR__.'/settings.php';
