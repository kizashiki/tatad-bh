<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Tenant;
use Illuminate\Support\Facades\Route;

/*
| Public website
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/rooms', [PublicController::class, 'rooms'])->name('rooms.index');
Route::get('/rooms/{room:number}', [PublicController::class, 'room'])->name('rooms.show');
Route::get('/house-rules', [PublicController::class, 'rules'])->name('rules');

Route::get('/rooms/{room:number}/apply', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/rooms/{room:number}/apply', [ApplicationController::class, 'store'])
    ->middleware('throttle:5,1')->name('applications.store');
Route::get('/applications/submitted/{reference}', [ApplicationController::class, 'submitted'])->name('applications.submitted');
Route::match(['get', 'post'], '/applications/track', [ApplicationController::class, 'track'])
    ->middleware('throttle:20,1')->name('applications.track');

/*
| Authentication
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showTenantLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'tenantLogin'])->middleware('throttle:6,1');
    Route::get('/owner/login', [AuthController::class, 'showOwnerLogin'])->name('owner.login');
    Route::post('/owner/login', [AuthController::class, 'ownerLogin'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/account/password', [PasswordController::class, 'update'])->name('password.update');
});

/*
| Tenant portal
*/
Route::middleware(['auth', 'role:tenant'])->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('/', [Tenant\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/rental', [Tenant\DashboardController::class, 'rental'])->name('rental');
    Route::get('/announcements', [Tenant\DashboardController::class, 'announcements'])->name('announcements');
    Route::get('/rules', [Tenant\DashboardController::class, 'rules'])->name('rules');

    Route::get('/messages', [Tenant\ConcernController::class, 'index'])->name('concerns.index');
    Route::post('/messages', [Tenant\ConcernController::class, 'store'])->name('concerns.store');
    Route::get('/messages/{concern}', [Tenant\ConcernController::class, 'show'])->name('concerns.show');
    Route::post('/messages/{concern}/reply', [Tenant\ConcernController::class, 'reply'])->name('concerns.reply');
});

/*
| Owner / admin portal
*/
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [Owner\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('rooms', Owner\RoomController::class)->except('show');

    Route::get('/applications', [Owner\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [Owner\ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/approve', [Owner\ApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/decline', [Owner\ApplicationController::class, 'decline'])->name('applications.decline');

    Route::get('/tenants', [Owner\TenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/create', [Owner\TenantController::class, 'create'])->name('tenants.create');
    Route::post('/tenants', [Owner\TenantController::class, 'store'])->name('tenants.store');
    Route::get('/tenants/{tenancy}', [Owner\TenantController::class, 'show'])->name('tenants.show');
    Route::put('/tenants/{tenancy}', [Owner\TenantController::class, 'update'])->name('tenants.update');
    Route::post('/tenants/{tenancy}/end', [Owner\TenantController::class, 'end'])->name('tenants.end');
    Route::post('/tenants/{tenancy}/reset-password', [Owner\TenantController::class, 'resetPassword'])->name('tenants.reset-password');
    Route::post('/tenants/{tenancy}/payments', [Owner\TenantController::class, 'storePayment'])->name('tenants.payments.store');
    Route::delete('/payments/{payment}', [Owner\TenantController::class, 'destroyPayment'])->name('payments.destroy');

    Route::get('/concerns', [Owner\ConcernController::class, 'index'])->name('concerns.index');
    Route::get('/concerns/{concern}', [Owner\ConcernController::class, 'show'])->name('concerns.show');
    Route::post('/concerns/{concern}/reply', [Owner\ConcernController::class, 'reply'])->name('concerns.reply');
    Route::post('/concerns/{concern}/status', [Owner\ConcernController::class, 'toggleStatus'])->name('concerns.status');

    Route::resource('announcements', Owner\AnnouncementController::class)->except('show');
    Route::resource('rules', Owner\HouseRuleController::class)->except('show');
});
