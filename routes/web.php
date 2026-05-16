<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('farmers', FarmerController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('schemes', SchemeController::class);
    Route::resource('products', ProductController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('users', UserController::class);
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    
    Route::get('beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::post('beneficiaries/assign', [BeneficiaryController::class, 'assign'])->name('beneficiaries.assign');
    Route::post('beneficiaries/{beneficiary}/status', [BeneficiaryController::class, 'updateStatus'])->name('beneficiaries.updateStatus');
});

// Staff Routes
Route::middleware(['auth', 'staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboard::class, 'index'])->name('dashboard');
    
    // Farmer management for staff (view, add, edit)
    Route::resource('farmers', FarmerController::class)->except(['destroy']);
    
    // Scheme view for staff
    Route::get('/schemes', [SchemeController::class, 'index'])->name('schemes.index');
    
    // Product management for staff (view, add, edit)
    Route::resource('products', ProductController::class)->except(['destroy']);
    
    // Beneficiary tracking for staff (view, update status)
    Route::get('beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::post('beneficiaries/{beneficiary}/status', [BeneficiaryController::class, 'updateStatus'])->name('beneficiaries.updateStatus');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications/mark-as-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    })->name('notifications.markRead');
});
