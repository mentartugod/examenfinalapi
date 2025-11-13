<?php

use Illuminate\Http\Request;

use App\Http\Controllers\UserController;  //ya
use App\Http\Controllers\CartController;  //ya
use App\Http\Controllers\CategoryController;  //ya
use App\Http\Controllers\CompanyController;  //ya
use App\Http\Controllers\DeliveryController;  //ya
use App\Http\Controllers\OrdertController;  //ya
use App\Http\Controllers\ProductController;  //ya
use App\Http\Controllers\RolController;  //ya
use App\Http\Controllers\ServiceController; //ya
use App\Http\Controllers\Vehicle;



use Illuminate\Support\Facades\Route;


// ======================= USERS =======================
Route::get('users', [UserController::class, 'index'])->name('api.v1.users.index');
Route::post('users', [UserController::class, 'store'])->name('api.v1.users.store');
Route::get('users/{user}', [UserController::class, 'show'])->name('api.v1.users.show');


// ======================= CartController(1:1) =======================
Route::get('carts', [CartController::class, 'index'])->name('api.v1.carts.index');
Route::post('carts', [CartController::class, 'store'])->name('api.v1.carts.store');
Route::get('carts/{cart}', [CartController::class, 'show'])->name('api.v1.carts.show');

// ======================= CategoryController (1:1) =======================
Route::get('categories', [CategoryController::class, 'index'])->name('api.v1.categories.index');
Route::post('categories', [CategoryController::class, 'store'])->name('api.v1.categories.store');
Route::get('categories/{category}', [CategoryController::class, 'show'])->name('api.v1.categories.show');



// ======================= CompanyController (1:1) =======================
Route::get('companies', [CompanyController::class, 'index'])->name('api.v1.companies.index');
Route::post('companies', [CompanyController::class, 'store'])->name('api.v1.companies.store');
Route::get('companies/{company}', [CompanyController::class, 'show'])->name('api.v1.companies.show');





// ======================= DeliveryController =======================
Route::get('deliveries', [DeliveryController::class, 'index'])->name('api.v1.deliveries.index');
Route::post('deliveries', [DeliveryController::class, 'store'])->name('api.v1.deliveries.store');
Route::get('deliveries/{delivery}', [DeliveryController::class, 'show'])->name('api.v1.deliveries.show');





// ======================= OrdertController =======================
Route::get('orders', [OrdertController::class, 'index'])->name('api.v1.orders.index');
Route::post('orders', [OrdertController::class, 'store'])->name('api.v1.orders.store');
Route::get('orders/{order}', [OrdertController::class, 'show'])->name('api.v1.orders.show');





// ======================= ProductController =======================
Route::get('products', [ProductController::class, 'index'])->name('api.v1.products.index');
Route::post('products', [ProductController::class, 'store'])->name('api.v1.products.store');
Route::get('products/{product}', [ProductController::class, 'show'])->name('api.v1.products.show');





// ======================= RolController =======================
Route::get('rols', [RolController::class, 'index'])->name('api.v1.rols.index');
Route::post('rols', [RolController::class, 'store'])->name('api.v1.rols.store');
Route::get('rols/{rol}', [RolController::class, 'show'])->name('api.v1.rols.show');







// ======================= ServiceController =======================
Route::get('services', [ServiceController::class, 'index'])->name('api.v1.services.index');
Route::post('services', [ServiceController::class, 'store'])->name('api.v1.services.store');
Route::get('services/{service}', [ServiceController::class, 'show'])->name('api.v1.services.show');





// ======================= Vehicle =======================
Route::get('vehicles', [Vehicle::class, 'index'])->name('api.v1.vehicles.index');
Route::post('vehicles', [Vehicle::class, 'store'])->name('api.v1.vehicles.store');
Route::get('vehicles/{vehicle}', [Vehicle::class, 'show'])->name('api.v1.vehicles.show');