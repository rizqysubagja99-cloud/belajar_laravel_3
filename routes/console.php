<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;


// ======================
// BASIC ROUTES
// ======================

Route::get('/basic', fn () => 'GET request');

Route::post('/basic', fn () => 'POST request');

Route::put('/basic', fn () => 'PUT request');

Route::patch('/basic', fn () => 'PATCH request');

Route::delete('/basic', fn () => 'DELETE request');


// ======================
// ROUTE PARAMETERS
// ======================

Route::get('/users/{id}', function (int $id) {
    return "User ID: {$id}";
});

Route::get('/users/{id}/posts/{postId}', function (
    int $id,
    ?int $postId = null
) {
    return "User {$id}, Post {$postId}";
});


// ======================
// ADMIN ROUTES
// ======================

Route::get(
    '/admin/dashboard',
    [AdminController::class, 'index']
)->name('admin.dashboard');

Route::get('/admin/users', function () {
    return 'Admin Users';
})->name('admin.users');


// ======================
// PRODUCT ROUTES
// ======================

Route::resource('products', ProductController::class);


// ======================
// ORDER ROUTES
// ======================

Route::resource('orders', OrderController::class)
    ->except(['create', 'edit']);


// ======================
// CATEGORY ROUTES
// ======================

Route::resource('categories', CategoryController::class)
    ->except(['create', 'edit']);


// ======================
// CATEGORY PRODUCT ROUTES
// ======================

Route::resource(
    'categories.products',
    CategoryProductController::class
)->only([
    'index',
    'create',
    'store'
]);


// ======================
// REDIRECT ROUTE
// ======================

Route::redirect(
    '/old-url',
    '/products'
);


// ======================
// FALLBACK ROUTE
// ======================

Route::fallback(function () {
    return '404 Page Not Found';
});
