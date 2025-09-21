<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BkashPaymentController;



Route::get('/', function () {
    return view('welcome');
});
Route::view('/login', 'login')->name('login');
Route::view('/signup', 'signup')->name('signup');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/users', [UserController::class, 'index'])->name('users.index');



Route::prefix('admin')->group(function() {
    Route::get('/home', [AdminController::class, 'index'])->name('admin.home');
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::delete('/admin/products/bulk-delete', [ProductController::class, 'bulkDelete'])->name('admin.products.bulkDelete');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::post('/logout', [AuthController::class,'logout'])->name('admin.logout');
});

Route::prefix('admin')->group(function() {

    Route::get('/login', [AuthController::class,'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class,'login'])->name('admin.login.submit');
    Route::get('/register', [AuthController::class,'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class,'register'])->name('admin.register.submit');
    Route::middleware('auth:admin')->group(function() {
            Route::get('/home', function() {
                    return view('admin.home');
                })->name('admin.home');
            });
        });

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function() {
    Route::get('/home', function() {
                return view('home');
            })->name('home');
        });

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/buy-selected', [CartController::class, 'buySelected'])->name('cart.buy.selected');

        // Payment routes
Route::get('/payment', [BkashPaymentController::class, 'show'])->name('payment.show');
Route::post('/bkash-payment', [BkashPaymentController::class, 'store'])->name('bkash.payment');
Route::get('/admin/payments', [BkashPaymentController::class, 'index'])->name('admin.payments.index');



