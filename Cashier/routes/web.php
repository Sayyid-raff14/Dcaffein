<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Kasir\OrderController;
use App\Http\Controllers\Kasir\PaymentController;
use App\Http\Controllers\Chef\OrderController as ChefOrderController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\ReportController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/guest/orders', [\App\Http\Controllers\GuestOrderController::class, 'store'])->name('guest.orders.store');

// Debug route
Route::get('/debug/test-order', function() {
    return response()->json(['status' => 'ok', 'message' => 'Server is working']);
});

Route::get('/debug/logs', function() {
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $lines = array_slice(explode("\n", $logs), -50);
        return '<pre>' . htmlspecialchars(implode("\n", $lines)) . '</pre>';
    }
    return 'No log file found';
});

Route::get('/debug/orders', function() {
    $orders = \App\Models\Order::with('orderItems')->get();
    return response()->json([
        'total_orders' => $orders->count(),
        'orders' => $orders
    ]);
});

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('menus', AdminMenuController::class);
    Route::resource('users', UserController::class);
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// Kasir routes
Route::middleware(['auth', 'role:kasir,admin'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::resource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('orders/{order}/payment', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('orders/{order}/payment', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('orders/{order}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('orders/{order}/receipt/print', [PaymentController::class, 'printReceipt'])->name('payments.print');
});

// Manager routes
Route::middleware(['auth', 'role:manager,admin'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/sales/pdf', [ReportController::class, 'exportSalesPdf'])->name('reports.sales.pdf');
    Route::get('/reports/financial/pdf', [ReportController::class, 'exportFinancialPdf'])->name('reports.financial.pdf');
});

// Chef routes (optional - untuk melihat pesanan yang perlu disiapkan)
Route::middleware(['auth', 'role:chef,admin'])->prefix('chef')->name('chef.')->group(function () {
    Route::get('/orders', [ChefOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [ChefOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [ChefOrderController::class, 'updateStatus'])->name('orders.update-status');
});
