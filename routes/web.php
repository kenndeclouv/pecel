<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard (all logged-in users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── Profile (all logged-in users) ────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.photo.remove');

    // ─── Orders (users with orders:view or orders:create) ─────────────────────
    Route::middleware(['permission:orders:view|orders:create|orders:manage'])->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });

    Route::middleware(['permission:orders:create|orders:manage'])->group(function () {
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    });

    // Payment (user must own or manage the order — controller enforces ownership)
    Route::middleware(['permission:orders:view|orders:create|orders:manage'])->group(function () {
        Route::get('/orders/{order}/pay', [PaymentController::class, 'show'])->name('payment.show');
        Route::post('/orders/{order}/pay', [PaymentController::class, 'confirm'])->name('payment.confirm');
    });

    // ─── Admin-only: order management ─────────────────────────────────────────
    Route::middleware(['permission:orders:manage'])->group(function () {
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });

    // ─── Admin-only: products & categories ────────────────────────────────────
    Route::middleware(['permission:products:view|products:create|products:edit|products:delete'])->group(function () {
        Route::resource('products', ProductController::class);
    });

    Route::middleware(['permission:categories:view|categories:create|categories:edit|categories:delete'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
    });

    // ─── Super-admin only: users & roles ──────────────────────────────────────
    Route::middleware(['permission:users:view|users:create|users:update|users:delete'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::middleware(['permission:roles:view|roles:create|roles:update|roles:delete'])->group(function () {
        Route::resource('roles', RoleController::class);
        Route::get('/roles/{role}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
        Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');
    });

    // ─── Development ──────────────────────────────────────────────────────────
    Route::get('/error/{code}', function ($code) {
        abort($code);
    });
});

Route::get('/email-test', function () {
    return view('emails.reset-password', [
        'url' => '#',
        'user' => \App\Models\User::first(),
        'appName' => config('app.name'),
        'expireIn' => config('auth.passwords.users.expire', 60),
    ]);
});
