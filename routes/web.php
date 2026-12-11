<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionExportController;
use App\Http\Controllers\TransactionPdfController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\SalesReportExportController;
use App\Http\Controllers\ExpenseController;


Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('categories', CategoryController::class);

Route::get('/products/low-stock', [ProductController::class, 'lowStock'])
    ->name('products.low-stock');

Route::resource('products', ProductController::class);

Route::get('/stock-movements/unpaid', [StockMovementController::class, 'unpaid'])
    ->name('stock-movements.unpaid');

Route::resource('stock-movements', StockMovementController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::patch('/stock-movements/{stockMovement}/pay', [StockMovementController::class, 'pay'])
    ->name('stock-movements.pay');

Route::resource('suppliers', SupplierController::class);

Route::resource('expenses', ExpenseController::class);

Route::get('/transactions/export', [TransactionExportController::class, 'export'])
    ->name('transactions.export');

Route::get('/transactions/export-pdf', [TransactionPdfController::class, 'export'])
    ->name('transactions.export-pdf');

// EXPORT LAPORAN PENJUALAN
Route::get('/reports/sales/export-excel', [SalesReportExportController::class, 'exportExcel'])
    ->name('reports.sales.export-excel');

Route::get('/reports/sales/export-pdf', [SalesReportExportController::class, 'exportPdf'])
    ->name('reports.sales.export-pdf');

// HALAMAN LAPORAN PENJUALAN
Route::get('/reports/sales', [SalesReportController::class, 'index'])
    ->name('reports.sales');

Route::resource('transactions', TransactionController::class);