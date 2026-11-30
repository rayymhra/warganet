<?php
use App\Http\Controllers\{AuthController, PublicController, ConversationController};
use App\Http\Controllers\Resident\{ReportController as ResidentReport, PokeController as ResidentPoke};
use App\Http\Controllers\Admin\{DashboardController, CrudController, VendorController as AdminVendor, ReportController as AdminReport};
use App\Http\Controllers\Vendor\{DashboardController as VendorDashboard, BusinessController as VendorBusiness, CheckInController, PokeController as VendorPoke};
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/schedules', [PublicController::class, 'schedules']);
Route::get('/announcements', [PublicController::class, 'announcements']);
Route::get('/emergency-alerts', [PublicController::class, 'alerts']);
Route::get('/businesses', [PublicController::class, 'businesses']);
Route::get('/businesses/{business}', [PublicController::class, 'business'])->whereNumber('business');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm']);
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// ---- Warga ----
Route::middleware(['auth', CheckRole::class . ':resident'])->group(function () {
    Route::post('/businesses/{business}/pokes', [ResidentPoke::class, 'store'])->middleware('throttle:10,1')->whereNumber('business');
});
Route::middleware(['auth', CheckRole::class . ':resident'])->prefix('resident')->group(function () {
    Route::get('/dashboard', [ResidentReport::class, 'dashboard']);
    Route::get('/reports/create', [ResidentReport::class, 'create']);
    Route::post('/reports', [ResidentReport::class, 'store']);
    Route::get('/pokes', [ResidentPoke::class, 'index']);
    Route::patch('/pokes/{poke}/cancel', [ResidentPoke::class, 'cancel']);
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
    Route::post('/conversations/{conversation}/messages', [ConversationController::class, 'send'])->middleware('throttle:30,1');
    Route::get('/vendor-application', [\App\Http\Controllers\Resident\VendorApplicationController::class, 'create']);
Route::post('/vendor-application', [\App\Http\Controllers\Resident\VendorApplicationController::class, 'store']);
});

// ---- Vendor ----
Route::middleware(['auth', CheckRole::class . ':vendor'])->prefix('vendor')->group(function () {
    Route::get('/dashboard', [VendorDashboard::class, 'index']);
    Route::get('/business', [VendorBusiness::class, 'edit']);
    Route::put('/business', [VendorBusiness::class, 'update']);
    Route::patch('/business/availability', [VendorBusiness::class, 'availability']);
    Route::get('/check-ins', [CheckInController::class, 'index']);
    Route::post('/check-ins', [CheckInController::class, 'store'])->middleware('throttle:20,1');
    Route::delete('/check-ins/current', [CheckInController::class, 'end']);
    Route::get('/pokes', [VendorPoke::class, 'index']);
    Route::patch('/pokes/{poke}/respond', [VendorPoke::class, 'respond']);
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
    Route::post('/conversations/{conversation}/messages', [ConversationController::class, 'send'])->middleware('throttle:30,1');
});

// ---- Pengurus ----
$crud = ['schedules', 'announcements', 'businesses'];
Route::middleware(['auth', CheckRole::class . ':admin'])->prefix('admin')->group(function () use ($crud) { 
    Route::get('/vendor-applications', [\App\Http\Controllers\Admin\VendorApplicationController::class, 'index']);
Route::patch('/vendor-applications/{application}/approve', [\App\Http\Controllers\Admin\VendorApplicationController::class, 'approve']);
Route::patch('/vendor-applications/{application}/reject', [\App\Http\Controllers\Admin\VendorApplicationController::class, 'reject']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/reports', [AdminReport::class, 'index']);
    Route::get('/reports/{report}', [AdminReport::class, 'show']);
    Route::patch('/reports/{report}/status', [AdminReport::class, 'status']);
    Route::get('/external-alerts', [AdminReport::class, 'external']);

    Route::get('/vendors', [AdminVendor::class, 'index']);
    Route::post('/vendors', [AdminVendor::class, 'store']);
    Route::delete('/vendors/{user}', [AdminVendor::class, 'destroy']);

    Route::get('/{res}', [CrudController::class, 'index'])->whereIn('res', $crud);
    Route::post('/{res}', [CrudController::class, 'store'])->whereIn('res', $crud);
    Route::get('/{res}/{id}/edit', [CrudController::class, 'edit'])->whereIn('res', $crud)->whereNumber('id');
    Route::put('/{res}/{id}', [CrudController::class, 'update'])->whereIn('res', $crud)->whereNumber('id');
    Route::delete('/{res}/{id}', [CrudController::class, 'destroy'])->whereIn('res', $crud)->whereNumber('id');
});
