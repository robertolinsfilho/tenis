<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ConfigController;
use App\Http\Controllers\Admin\CreditMemoController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware(['auth:admin', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/sales/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/sales/orders/export', [OrderController::class, 'export'])->name('orders.export');
    Route::post('/sales/orders/mass', [OrderController::class, 'mass'])->name('orders.mass');
    Route::get('/sales/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/sales/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/sales/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/sales/orders/{order}/credit-memo', [OrderController::class, 'creditMemo'])->name('orders.credit-memo');
    Route::post('/sales/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/sales/orders/{order}/hold', [OrderController::class, 'hold'])->name('orders.hold');
    Route::post('/sales/orders/{order}/unhold', [OrderController::class, 'unhold'])->name('orders.unhold');
    Route::post('/sales/orders/{order}/comment', [OrderController::class, 'comment'])->name('orders.comment');

    Route::get('/sales/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/sales/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

    Route::get('/sales/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/sales/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');

    Route::get('/sales/credit-memos', [CreditMemoController::class, 'index'])->name('credit-memos.index');
    Route::get('/sales/credit-memos/{memo}', [CreditMemoController::class, 'show'])->name('credit-memos.show');

    Route::get('/catalog/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/catalog/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/catalog/products', [ProductController::class, 'store'])->name('products.store');
    Route::post('/catalog/products/mass', [ProductController::class, 'mass'])->name('products.mass');
    Route::get('/catalog/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::put('/catalog/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/catalog/products/{product}/images', [ProductController::class, 'storeImages'])->name('products.images.store');
    Route::delete('/catalog/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

    Route::get('/catalog/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/catalog/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    Route::put('/catalog/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');

    Route::get('/stores/configuration', [ConfigController::class, 'index'])->name('config');
    Route::post('/stores/configuration/test-mail', [ConfigController::class, 'testMail'])->name('config.test-mail');
});
