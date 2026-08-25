<?php

use App\Models\WPIC\Products;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsernController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', fn() => redirect()->route('login'));

// Only guests (not logged in) can see these
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');//validate user
    Route::post('/register', [AuthController::class, 'register']);//create user
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');//validate login
    Route::post('/login', [AuthController::class, 'login']);//create login
});

// Only logged-in users can see these (authentication)
Route::middleware(['auth', 'nocache'])->group(function () {
    //without controller go t dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    //   Route::middleware('role:admin')->group(function () {
    //      Route::get('/admin', fn () => view('admin'))->name('admin');
    Route::get('/admin', [UsernController::class, 'create'])->name('admin');
    //Route::get('/dummy', fn () => view('dummy'))->name('dummy');    
    Route::get('/master', fn() => view('backend.logout'))->name('master');
    Route::get('/admin_home', fn() => view('backend.admindashboard'))->name('homepage');
    //Route::get('/admin_home', fn () => view('layouts.homepage'))->name('homepage');
    Route::get('/admin_createuser', fn() => view('backend.createuserpage'))->name('admin_createuser');
    Route::get('/users/datatable', [UsernController::class, 'usersDataTable'])->name('users.datatable');

    Route::get('/users', [UsernController::class, 'index'])->middleware('permission:view users'); // list all users
    Route::get('/users/{id}', [UsernController::class, 'show'])->middleware('permission:view users');
    // one user (for edit)
    Route::post('/users', [UsernController::class, 'store'])->middleware('permission:create users');      // create
    Route::put('/users/{id}', [UsernController::class, 'update'])->middleware('permission:edit users'); // update
    Route::delete('/users/{id}', [UsernController::class, 'destroy'])->middleware('permission:delete users');

    Route::get('/pppp', [CustomerController::class, 'index'])->name('get_all_products');


    // delete
    Route::post('/upload-image', [UsernController::class, 'uploadImage'])
        ->middleware('permission:create users|edit users');
    //uploadimage




    //    });

    //   Route::middleware('role:user')->group(function () {
    // Show the products page (Blade view)
    Route::get('/customer', [CustomerController::class, 'index'])
        ->name('customer');
        Route::get('/customer/products/datatable', [CustomerController::class, 'productsDataTable'])
    ->name('products.datatable');
    Route::post('/products', [CustomerController::class, 'store'])
        ->name('products.store');
    // Return products as JSON (AJAX/API)
    Route::get('/customer/products', [CustomerController::class, 'getProducts'])
        ->name('customer_products');
    Route::put('/products/{id}', [CustomerController::class, 'update'])
        ->name('products.update');
    Route::delete('/products/{id}', [CustomerController::class, 'destroy'])
        ->name('products.destroy');
    Route::get(
        '/products/next-sku/{category}',
        [CustomerController::class, 'nextSku']
    )->name('products.nextSku');

    Route::post('/upload-products', [CustomerController::class, 'uploadProducts']);

    //  });








});









