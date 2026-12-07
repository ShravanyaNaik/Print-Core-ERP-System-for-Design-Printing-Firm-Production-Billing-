<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\VendorPaymentController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\AccountantController;
use App\Http\Controllers\CustomerController;


Route::get('/', [LoginController::class, 'showLogin']);
Route::get('/login', [LoginController::class, 'showLogin']); 

Route::post('/login', [LoginController::class, 'login']);

Route::get('/admin/dashboard', [LoginController::class, 'dashboard']);
Route::get('/logout', [LoginController::class, 'logout']);


Route::get('/admin/users', [UserController::class, 'index']);
Route::get('/admin/UserCreate', [UserController::class, 'create']);
Route::post('/users/store', [UserController::class, 'store']);
Route::get('/users/edit/{id}', [UserController::class, 'edit']);
Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/delete/{id}', [UserController::class, 'delete']);

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/settings', function () {
    return view('settings');
});
Route::get('/admin/services', [LoginController::class, 'services']);
Route::post('/services/update-price/{id}',[LoginController::class, 'updatePrice'])->name('services.updatePrice');
Route::get('/admin/materials', [LoginController::class, 'materials']);
Route::get('/admin/material_create', [LoginController::class, 'create']);
Route::post('/materials/store', [LoginController::class, 'store']);

Route::get('/admin/material_edit/{id}', [LoginController::class, 'edit1']);
Route::post('/materials/update/{id}', [LoginController::class, 'update1']);

Route::get('/materials/delete/{id}', [LoginController::class, 'delete1']);Route::get('/admin/tax', [LoginController::class, 'tax']);
Route::get('/admin/audit', [LoginController::class, 'auditLogs']);
Route::get('/admin/reports', [LoginController::class, 'reports']);


Route::get('/orders/create', [OrderController::class, 'create']);
Route::post('/orders/store', [OrderController::class, 'store']);
Route::get('/orders/list', [OrderController::class, 'list']);

Route::get('/sales/dashboard', [SalesOrderController::class, 'dashboard']);
Route::get('/sales/create', [SalesOrderController::class, 'create']);
Route::post('/sales/store', [SalesOrderController::class, 'store']);
Route::get('/sales/orders', [SalesOrderController::class, 'index']);

Route::get('/sales/confirm/{id}', [SalesOrderController::class, 'confirm']);
Route::get('/sales/delivered/{id}', [SalesOrderController::class, 'delivered']);

Route::get('/design/index', [DesignController::class, 'index']);
Route::get('/design/orders', [DesignController::class, 'orders']);
Route::get('/design/dashboard', [DesignController::class, 'dashboard']);
Route::post('/design/assign/{id}', [DesignController::class, 'assignDesigner']);
Route::post('/design/upload/{id}', [DesignController::class, 'uploadArtwork']);
Route::post('/design/approve/{id}', [DesignController::class, 'approveDesign']);
Route::post('/design/reject/{id}', [DesignController::class, 'reject']);

Route::get('/production/dashboard', [ProductionController::class, 'dashboard']);
Route::get('/production/index', [ProductionController::class, 'index']);
Route::get('/production/create', [ProductionController::class, 'create']);
Route::post('/production/store', [ProductionController::class, 'store']);
Route::post('/production/status/{id}', [ProductionController::class, 'updateStatus']);
Route::get('/production/reject/{id}', [ProductionController::class, 'reject']);
Route::get('/production/rework/{id}', [ProductionController::class, 'rework']);
Route::get('/production/job-status',[ProductionController::class, 'jobStatus']);


Route::get('/inventory/items', [InventoryController::class, 'index']);
Route::get('/inventory/create', [InventoryController::class, 'create']);
Route::post('/inventory/store', [InventoryController::class, 'store']);
Route::post('/inventory/stock-in/{id}', [InventoryController::class, 'stockIn']);
Route::post('/inventory/stock-out/{id}', [InventoryController::class, 'stockOut']);


Route::get('/vendors/index', [VendorController::class, 'index']);
Route::get('/vendors/create', [VendorController::class, 'create']);
Route::post('/vendors/store', [VendorController::class, 'store']);


Route::get('/inventory/purchase/create', [PurchaseController::class, 'create']);
Route::post('/inventory/purchase/store', [PurchaseController::class, 'store']);
Route::get('/inventory/purchases', [PurchaseController::class, 'index']);

Route::get('/inventory/stockout', [StockOutController::class, 'index']);
Route::get('/inventory/stockout/create', [StockOutController::class, 'create']);
Route::post('/inventory/stockout/store', [StockOutController::class, 'store']);

Route::get('/inventory/payments', [VendorPaymentController::class,'index']);
Route::get('/inventory/payments/create', [VendorPaymentController::class,'create']);
Route::post('/inventory/payments/store', [VendorPaymentController::class,'store']);

Route::get('/inventory/reports', [InventoryReportController::class, 'index']);
Route::get('/inventory/reports/low-stock', [InventoryReportController::class, 'lowStock']);
Route::get('/inventory/reports/usage', [InventoryReportController::class, 'usage']);
Route::get('/inventory/reports/vendor', [InventoryReportController::class, 'vendorWise']);


Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm']);
Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword']);


Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');

Route::get('/billing/create/{id?}', [BillingController::class, 'create'])
    ->name('billing.create');
Route::post('/billing/store', [BillingController::class, 'store'])->name('billing.store');

Route::get('/billing/show/{id}', [BillingController::class, 'show'])->name('billing.show');
Route::get('/billing/{id}/share', [BillingController::class, 'share'])->name('billing.share');
Route::get('/billing/{id}/edit', [BillingController::class, 'edit'])->name('billing.edit');
Route::put('/billing/{id}', [BillingController::class, 'update'])->name('billing.update'); 
Route::delete('/billing/{id}', [BillingController::class, 'destroy'])->name('billing.destroy');

Route::get('/billing/{id}/paymentrecords', [BillingController::class, 'paymentForm'])
    ->name('billing.paymentForm');
Route::get('/billing/print/{id}', [BillingController::class, 'print'])->name('billing.print');
Route::get('/billing/{id}/exportpdf', [BillingController::class, 'exportPdf'])
    ->name('billing.exportpdf');
Route::get('/billing/{id}/reminder',[BillingController::class, 'sendReminder'])->name('billing.reminder');
Route::post('/billing/{id}/paymentrecords',[BillingController::class, 'storePayment'])->name('billing.storePayment');
Route::resource('tax', TaxController::class);

Route::get('/billing/pay-now/{id}/{method}',
    [BillingController::class, 'payNow'])
    ->name('billing.payNow');
Route::get('/billing/payment-page/{id}',
    [BillingController::class, 'paymentPage'])
    ->name('billing.paymentPage');



Route::prefix('accountant')->group(function () {

    Route::get('/', [AccountantController::class, 'dashboard'])->name('accountant.dashboard');

    Route::get('/dashboard', [AccountantController::class, 'dashboard']);

    Route::get('/reconciliation', [AccountantController::class, 'reconciliation'])->name('accountant.reconciliation');

    Route::get('/expenses', [AccountantController::class, 'expenses'])->name('accountant.expenses');

    Route::get('/reports', [AccountantController::class, 'reports'])->name('accountant.reports');

    Route::post('/accountant/store-expense', [AccountantController::class, 'storeExpense'])
    ->name('accountant.storeExpense');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER MODULE
|--------------------------------------------------------------------------
*/


Route::middleware('customer.auth')->group(function () {

    Route::get('/customer/dashboard',
        [CustomerController::class, 'dashboard']);

    Route::get('/customer/job-status',
        [CustomerController::class, 'jobStatus']);

    Route::get('/customer/payment-history',
        [CustomerController::class, 'paymentHistory']);

    Route::get('/customer/design-approval',
        [CustomerController::class, 'designApproval']);

    Route::post('/customer/design-approval/{id}', [CustomerController::class, 'updateDesignApproval']);

    Route::get('/customer/place-order', [CustomerController::class, 'createOrder']);
    Route::post('/customer/place-order', [CustomerController::class, 'storeOrder']);
    Route::get('/customer/invoice/{id}',[CustomerController::class, 'downloadInvoice'])->name('customer.invoice');
    Route::get('/customer/invoice', [CustomerController::class, 'allInvoices'])
    ->name('customer.invoice');
    Route::get('/billing/{id}/exportpdf', [BillingController::class, 'exportPdf'])
    ->name('billing.exportpdf');
});

Route::get('/admin/notifications', [LoginController::class, 'notifications']);

Route::get('/sales/notification',[SalesOrderController::class,'notification'])->name('sales.notification');

Route::get('/customer-register', [CustomerController::class, 'register'])
    ->name('customer.register');
Route::post('/customer-register', [CustomerController::class, 'registerStore']);