<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfinitePayWebhookController;
use App\Http\Controllers\PagBankWebhookController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/colecao/{handle}', [CollectionController::class, 'show'])->name('collection.show');
Route::get('/produto/{handle}', [ProductController::class, 'show'])->name('product.show');
Route::get('/busca', SearchController::class)->name('search');

Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrinho', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrinho', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/desejos', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/desejos', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pedido/{number}', [CheckoutController::class, 'show'])->name('order.show');
Route::get('/pedido/{number}/pagar', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::post('/pedido/{number}/pagar', [CheckoutController::class, 'refreshLink'])->name('checkout.pay.refresh');
Route::post('/pedido/{number}/simular', [CheckoutController::class, 'simulate'])->name('checkout.pay.simulate');
Route::get('/pedido/{number}/retorno', [CheckoutController::class, 'returned'])->name('checkout.return');
Route::get('/pedido/{number}/status', [CheckoutController::class, 'status'])->name('checkout.status');
Route::post('/webhooks/pagbank', PagBankWebhookController::class)->name('webhooks.pagbank');
Route::post('/webhooks/infinitepay', InfinitePayWebhookController::class)->name('webhooks.infinitepay');

Route::get('/rastreio', [TrackController::class, 'index'])->name('track');
Route::get('/sobre', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/entrar', [AuthController::class, 'login']);
    Route::get('/cadastrar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/cadastrar', [AuthController::class, 'register']);
    Route::get('/esqueci-senha', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/esqueci-senha', [AuthController::class, 'forgot'])->name('password.email');
    Route::get('/redefinir-senha/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/redefinir-senha', [AuthController::class, 'reset'])->name('password.update');
});

Route::post('/sair', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/conta', AccountController::class)->name('account')->middleware('auth');
