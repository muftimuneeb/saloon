<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BillController,
    CustomerController,
    ServiceController,
    ProductController,
    PackageController,
    ExpenseController,
    CashLedgerController,
    ReportController,
    StaffController,
    DashboardController,
    RolesController,
};

// ── Auth Routes ──
require __DIR__.'/auth.php';

// ── All Authenticated Routes ──
Route::middleware(['auth', 'verified'])->group(function () {

    // ── DASHBOARD — visible to everyone logged in ──
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ══════════════════════════════════════════════════════════
    //  BILLING
    //  All billing routes use only 'billing' permission
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:billing')->group(function () {

        // View pages
        Route::get('/bills',                    [BillController::class, 'index'])->name('bills.index');
        Route::get('/bills/create',             [BillController::class, 'create'])->name('bills.create');
        Route::get('/bills/library',            [BillController::class, 'library'])->name('bills.library');
        Route::get('/bills/{bill}/print',       [BillController::class, 'print'])->name('bills.print');
        Route::get('/payments/{payment}/print', [BillController::class, 'printPayment'])->name('payments.print');

        // Write actions
        Route::post('/bills',                   [BillController::class, 'store'])->name('bills.store');
        Route::post('/bills/collect-due',       [BillController::class, 'collectDue'])->name('bills.collectDue');
        Route::post('/bills/pay-general-due',   [BillController::class, 'payGeneralDue'])->name('bills.payGeneralDue');

        // Alias used by customers.blade.php pay-due modal
        Route::post('/payments/customer-pay',   [BillController::class, 'payGeneralDue'])->name('payments.customer_pay');

        // ── FIXED: AJAX Phone Check Route ──
        Route::post('/bills/check-phone',       [BillController::class, 'checkPhone'])->name('bills.checkPhone');
    });

    // ── Open to ALL authenticated users ──
    Route::post('/customers/quick', [CustomerController::class, 'storeQuick'])->name('customers.storeQuick');
    Route::post('/customers',       [CustomerController::class, 'store'])->name('customers.store');

    // ══════════════════════════════════════════════════════════
    //  CRM & CUSTOMERS
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:crm')->group(function () {
        Route::get('/customers',                    [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}',         [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/customers/{customer}/history', [CustomerController::class, 'history'])->name('customers.history');
    });

    Route::middleware('permission:crm,edit')->group(function () {
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    });

    Route::middleware('permission:crm,delete')->group(function () {
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // ══════════════════════════════════════════════════════════
    //  FINANCE & LEDGER
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:finance')->group(function () {
        Route::get('/ledger', [CashLedgerController::class, 'index'])->name('ledger.index');
    });

    // ══════════════════════════════════════════════════════════
    //  FINANCIAL REPORTS
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:reports')->group(function () {
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/pdf',   [ReportController::class, 'pdf'])->name('reports.pdf');
    });

    // ══════════════════════════════════════════════════════════
    //  INVENTORY
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:inventory')->group(function () {
        Route::resource('/services', ServiceController::class)->except(['show']);
        Route::resource('/products', ProductController::class)->except(['show']);
        Route::resource('/packages', PackageController::class)->except(['show']);
    });

    // ══════════════════════════════════════════════════════════
    //  STAFF & HR
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:staff_hr')->group(function () {
        Route::get('/staff',           [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff',          [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{user}',    [StaffController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/expenses',          [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses',         [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{exp}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    });

    // ══════════════════════════════════════════════════════════
    //  SETTINGS & ROLES
    // ══════════════════════════════════════════════════════════
    Route::middleware('permission:settings')->group(function () {
        Route::get('/settings/roles',        [RolesController::class, 'index'])->name('roles.index');
        Route::put('/settings/roles/{role}', [RolesController::class, 'update'])->name('roles.update');
    });

});