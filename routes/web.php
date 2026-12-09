<?php

use App\Http\Controllers\Admin as Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer as Customer;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — TripMate
|--------------------------------------------------------------------------
| Seluruh endpoint backend menggunakan web routes yang mengembalikan
| Blade views langsung. Saat template blade siap, tinggal dipanggil.
*/

// ==========================================
// Authentication Routes
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==========================================
// Regional Indonesia Address API Routes (AJAX)
// ==========================================
Route::prefix('regional')->as('regional.')->group(function () {
    Route::get('/provinces', [\App\Http\Controllers\RegionalAddressController::class, 'provinces'])->name('provinces');
    Route::get('/regencies', [\App\Http\Controllers\RegionalAddressController::class, 'regencies'])->name('regencies');
    Route::get('/districts', [\App\Http\Controllers\RegionalAddressController::class, 'districts'])->name('districts');
    Route::get('/villages', [\App\Http\Controllers\RegionalAddressController::class, 'villages'])->name('villages');
});

// ==========================================
// Public Customer Routes
// ==========================================
Route::get('/', [Customer\HomeController::class, 'index'])->name('home');

Route::prefix('destinations')->as('customer.destinations.')->group(function () {
    Route::get('/', [Customer\DestinationController::class, 'index'])->name('index');
    Route::get('/{slug}', [Customer\DestinationController::class, 'show'])->name('show');
});

Route::prefix('vehicles')->as('customer.vehicles.')->group(function () {
    Route::get('/', [Customer\VehicleController::class, 'index'])->name('index');
    Route::get('/{vehicle}', [Customer\VehicleController::class, 'show'])->name('show');
});

// ==========================================
// Authenticated Customer Routes
// ==========================================
Route::middleware('auth')->as('customer.')->group(function () {
    // 0. Dashboard Pelanggan
    Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');

    // 0.b Akun Saya (Profil & Identitas Pelanggan)
    Route::get('/account', [Customer\ProfileController::class, 'index'])->name('profile');
    Route::put('/account', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/account/password', [Customer\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/account/avatar', [Customer\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/account/documents', [Customer\ProfileController::class, 'updateDocument'])->name('profile.documents');
    Route::get('/account/documents/{type}', [Customer\ProfileController::class, 'previewDocument'])->name('profile.documents.preview');
    Route::put('/account/preferences', [Customer\ProfileController::class, 'updatePreferences'])->name('profile.preferences');

    // 1. Vacation Plans (Wizard Liburan & Rekomendasi)
    Route::prefix('vacation-plans')->as('vacation-plans.')->group(function () {
        Route::get('/', [Customer\VacationPlanController::class, 'index'])->name('index');
        Route::get('/create', [Customer\VacationPlanController::class, 'create'])->name('create');
        Route::post('/', [Customer\VacationPlanController::class, 'store'])->name('store');
        Route::get('/{vacationPlan}', [Customer\VacationPlanController::class, 'show'])->name('show');
        Route::delete('/{vacationPlan}', [Customer\VacationPlanController::class, 'destroy'])->name('destroy');

        // Recommendations sub-routes
        Route::get('/{vacationPlan}/recommendations', [Customer\RecommendationController::class, 'index'])->name('recommendations');
        Route::post('/{vacationPlan}/recommendations/regenerate', [Customer\RecommendationController::class, 'regenerate'])->name('recommendations.regenerate');
        Route::post('/{vacationPlan}/recommendations/{recommendation}/select', [Customer\RecommendationController::class, 'select'])->name('recommendations.select');
    });

    // 2. Bookings (Pemesanan & Riwayat)
    Route::prefix('bookings')->as('bookings.')->group(function () {
        Route::get('/', [Customer\BookingController::class, 'index'])->name('index');
        Route::get('/create', [Customer\BookingController::class, 'create'])->name('create');
        Route::post('/', [Customer\BookingController::class, 'store'])->name('store');
        Route::get('/{booking}', [Customer\BookingController::class, 'show'])->name('show');
        Route::post('/{booking}/cancel', [Customer\BookingController::class, 'cancel'])->name('cancel');

        // 3. Payment upload
        Route::get('/{booking}/payment', [Customer\PaymentController::class, 'show'])->name('payment');
        Route::post('/{booking}/payment', [Customer\PaymentController::class, 'store'])->name('payment.store');

        // 4. Review
        Route::get('/{booking}/review', [Customer\ReviewController::class, 'create'])->name('review.create');
        Route::post('/{booking}/review', [Customer\ReviewController::class, 'store'])->name('review.store');
    });

    // 3. Messages (Pesan Pelanggan <-> Admin/Staff)
    Route::prefix('messages')->as('messages.')->group(function () {
        Route::get('/', [Customer\MessageController::class, 'index'])->name('index');
        Route::post('/', [Customer\MessageController::class, 'store'])->name('store');
        Route::post('/{conversation}/reply', [Customer\MessageController::class, 'reply'])->name('reply');
    });
});

// ==========================================
// Admin Portal Authentication Routes (Dedicated)
// ==========================================
Route::prefix('admin')->as('admin.')->group(function () {
    Route::get('/portal', [Admin\AuthPortalController::class, 'portal'])->name('portal');
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthPortalController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthPortalController::class, 'login'])->name('login.post');
        Route::get('/forgot-password', [Admin\AuthPortalController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [Admin\AuthPortalController::class, 'sendResetLink'])->name('password.email');
    });
});

// ==========================================
// Staff & Admin Routes
// ==========================================
Route::prefix('admin')->as('admin.')->middleware(['auth', 'role:admin,staff', 'track.admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Admin & Staff Profile
    Route::prefix('profile')->as('profile.')->group(function () {
        Route::get('/', [Admin\ProfileController::class, 'index'])->name('index');
        Route::put('/', [Admin\ProfileController::class, 'update'])->name('update');
        Route::put('/password', [Admin\ProfileController::class, 'updatePassword'])->name('password');
        Route::post('/avatar', [Admin\ProfileController::class, 'updateAvatar'])->name('avatar');
    });

    // Bookings management
    Route::prefix('bookings')->as('bookings.')->middleware('permission:manage_bookings')->group(function () {
        Route::get('/', [Admin\BookingController::class, 'index'])->name('index');
        Route::get('/{booking}', [Admin\BookingController::class, 'show'])->name('show');
        Route::patch('/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('update-status');
    });

    // Document Verification (KTP & SIM)
    Route::prefix('documents')->as('documents.')->middleware('permission:verify_documents')->group(function () {
        Route::get('/', [Admin\DocumentVerificationController::class, 'index'])->name('index');
        Route::get('/{user}/{type}/preview', [Admin\DocumentVerificationController::class, 'preview'])->name('preview');
        Route::patch('/{user}/{type}/verify', [Admin\DocumentVerificationController::class, 'verify'])->name('verify');
        Route::patch('/{user}/{type}/reject', [Admin\DocumentVerificationController::class, 'reject'])->name('reject');
    });

    // Customer Management
    Route::prefix('customers')->as('customers.')->middleware('permission:manage_customers')->group(function () {
        Route::get('/', [Admin\CustomerController::class, 'index'])->name('index');
        Route::patch('/{customer}/toggle-active', [Admin\CustomerController::class, 'toggleActive'])->name('toggle-active');
    });

    // Rental Operations (Handover, Ongoing, Return)
    Route::prefix('operations')->as('operations.')->middleware('permission:manage_operations')->group(function () {
        Route::get('/', [Admin\RentalOperationController::class, 'index'])->name('index');
        Route::patch('/{booking}/handover', [Admin\RentalOperationController::class, 'handover'])->name('handover');
        Route::patch('/{booking}/return', [Admin\RentalOperationController::class, 'completeReturn'])->name('return');
    });

    // Inspections & Damage
    Route::prefix('inspections')->as('inspections.')->middleware('permission:manage_inspections')->group(function () {
        Route::get('/', [Admin\InspectionController::class, 'index'])->name('index');
        Route::post('/', [Admin\InspectionController::class, 'store'])->name('store');
        Route::patch('/{inspection}/status', [Admin\InspectionController::class, 'updateStatus'])->name('status');
    });

    // Settlement & Refund
    Route::prefix('settlements')->as('settlements.')->middleware('permission:manage_settlements')->group(function () {
        Route::get('/', [Admin\SettlementController::class, 'index'])->name('index');
        Route::post('/', [Admin\SettlementController::class, 'store'])->name('store');
        Route::patch('/{settlement}/approve', [Admin\SettlementController::class, 'approve'])->name('approve');
        Route::patch('/{settlement}/refund', [Admin\SettlementController::class, 'processRefund'])->name('refund');
    });

    // Messages / Inbox
    Route::prefix('messages')->as('messages.')->middleware('permission:manage_messages')->group(function () {
        Route::get('/', [Admin\MessageController::class, 'index'])->name('index');
        Route::post('/', [Admin\MessageController::class, 'storeConversation'])->name('store');
        Route::post('/{conversation}/reply', [Admin\MessageController::class, 'reply'])->name('reply');
        Route::patch('/{conversation}/resolve', [Admin\MessageController::class, 'resolve'])->name('resolve');
    });

    // Reports & Analytics
    Route::prefix('reports')->as('reports.')->middleware('permission:view_reports')->group(function () {
        Route::get('/', [Admin\ReportController::class, 'index'])->name('index');
        Route::get('/export', [Admin\ReportController::class, 'exportCsv'])->name('export');
    });

    // Payments management & verification
    Route::prefix('payments')->as('payments.')->middleware('permission:manage_payments')->group(function () {
        Route::get('/', [Admin\PaymentController::class, 'index'])->name('index');
        Route::get('/{payment}', [Admin\PaymentController::class, 'show'])->name('show');
        Route::patch('/{payment}/verify', [Admin\PaymentController::class, 'verify'])->name('verify');
        Route::patch('/{payment}/reject', [Admin\PaymentController::class, 'reject'])->name('reject');
    });

    // Maintenance scheduling
    Route::middleware('permission:manage_maintenance')->group(function () {
        Route::resource('maintenance', Admin\MaintenanceController::class);
    });

    // Fleet & Destination Management (Admin always, or Staff with permission)
    Route::middleware('permission:manage_destinations')->group(function () {
        Route::resource('destinations', Admin\DestinationController::class)->except(['show']);
    });

    Route::middleware('permission:manage_vehicles')->group(function () {
        Route::resource('vehicles', Admin\VehicleController::class)->except(['show']);
        Route::patch('vehicles/{vehicle}/status', [Admin\VehicleController::class, 'updateStatus'])->name('vehicles.status');
        Route::post('vehicles/{vehicle}/images', [Admin\VehicleController::class, 'storeImage'])->name('vehicles.images.store');
        Route::delete('vehicles/{vehicle}/images/{image}', [Admin\VehicleController::class, 'destroyImage'])->name('vehicles.images.destroy');
    });

    // ==========================================
    // Admin Only: Staff & System Settings
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('staff', Admin\StaffController::class)->except(['show']);
        Route::patch('staff/{staff}/toggle-active', [Admin\StaffController::class, 'toggleActive'])->name('staff.toggle-active');

        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
