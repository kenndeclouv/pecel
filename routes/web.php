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
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── Profile ──────────────────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.photo.remove');

    // ─── Access Control ───────────────────────────────────────────────────────
    Route::resource('roles', RoleController::class);

    Route::get('/roles/{role}/permissions', [RoleController::class, 'permissions'])
        ->name('roles.permissions');
    Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
        ->name('roles.permissions.update');

    Route::resource('users', UserController::class)->except(['show']);

    // ─── Products ─────────────────────────────────────────────────────────────
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);

    // ─── Orders ───────────────────────────────────────────────────────────────
    // NOTE: explicit named routes before resource to avoid collision
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // ─── Payment ──────────────────────────────────────────────────────────────
    Route::get('/orders/{order}/pay', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'confirm'])->name('payment.confirm');

    // ─── Development ───────────────────────────────────────────────────────────
    Route::get('/error/{code}', function ($code) {
        abort($code);
    });
});

Route::get('/email-test', function () {
    return view('emails.reset-password', [
        'url' => '#',
        'user' => User::first(),
        'appName' => config('app.name'),
        'expireIn' => config('auth.passwords.users.expire', 60),
    ]);
});
