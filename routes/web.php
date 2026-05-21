<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DonorRequestManageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\HospitalManageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\DonationController;
use App\Http\Controllers\User\HospitalController as UserHospitalController;
use App\Http\Controllers\User\IdentificationController;
use App\Http\Controllers\User\MedicalHistoryController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
Route::get('/admin/register', [AuthController::class, 'showAdminRegister'])->name('admin.register');
Route::post('/admin/register', [AuthController::class, 'adminRegister']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Donor portal — /donor/*
Route::middleware(['guard:donor', 'auth:donor', 'donor'])->prefix('donor')->name('user.')->group(function (): void {
    Route::get('/dashboard', UserDashboardController::class)->name('dashboard');

    Route::get('/hospitals', [UserHospitalController::class, 'index'])->name('hospitals.index');
    Route::get('/hospitals/{hospital}', [UserHospitalController::class, 'show'])->name('hospitals.show');

    Route::get('/account', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/account', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/identification', [IdentificationController::class, 'edit'])->name('identification.edit');
    Route::put('/identification', [IdentificationController::class, 'update'])->name('identification.update');

    Route::get('/medical', [MedicalHistoryController::class, 'edit'])->name('medical.edit');
    Route::put('/medical', [MedicalHistoryController::class, 'update'])->name('medical.update');

    Route::get('/schedule', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/schedule', [DonationController::class, 'store'])->name('donations.store');
});

// Legacy URLs — role-aware (admin stays on admin, donor goes to donor)
Route::get('/dashboard', [LegacyRedirectController::class, 'dashboard']);
Route::get('/profile', [LegacyRedirectController::class, 'profile']);
Route::get('/onboarding/identification', [LegacyRedirectController::class, 'identification']);
Route::get('/onboarding/medical', [LegacyRedirectController::class, 'medical']);
Route::get('/donations/schedule', [LegacyRedirectController::class, 'schedule']);
Route::get('/hospitals', [LegacyRedirectController::class, 'hospitals']);
Route::get('/hospitals/{hospital}', [LegacyRedirectController::class, 'hospitalShow']);

// Admin portal — /admin/*
Route::middleware(['guard:admin', 'auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('/hospitals', [HospitalManageController::class, 'index'])->name('hospitals.index');
    Route::get('/hospitals/create', [HospitalManageController::class, 'create'])->name('hospitals.create');
    Route::post('/hospitals', [HospitalManageController::class, 'store'])->name('hospitals.store');
    Route::get('/hospitals/{hospital}/edit', [HospitalManageController::class, 'edit'])->name('hospitals.edit');
    Route::put('/hospitals/{hospital}', [HospitalManageController::class, 'update'])->name('hospitals.update');
    Route::delete('/hospitals/{hospital}', [HospitalManageController::class, 'destroy'])->name('hospitals.destroy');

    Route::get('/requests', [DonorRequestManageController::class, 'index'])->name('requests.index');
    Route::get('/requests/{donation}', [DonorRequestManageController::class, 'show'])->name('requests.show');
    Route::post('/requests/{donation}/approve', [DonorRequestManageController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{donation}/reject', [DonorRequestManageController::class, 'reject'])->name('requests.reject');
    Route::post('/requests/{donation}/finding', [DonorRequestManageController::class, 'finding'])->name('requests.finding');

    Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
    Route::get('/donors/{donor}', [DonorController::class, 'show'])->name('donors.show');

    Route::get('/logs', ActivityLogController::class)->name('logs');

    Route::view('/account', 'admin.account')->name('account');
});
