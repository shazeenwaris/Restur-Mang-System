<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\TaxSettingController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Staff\AttendanceController as StaffAttendanceController;
use App\Http\Controllers\Staff\TableController as StaffTableController;
use App\Http\Controllers\Staff\ReservationController as StaffReservationController;
use App\Http\Controllers\Staff\MenuController as StaffMenuController;
use App\Http\Controllers\Staff\AccountController as StaffAccountController;




Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $restaurantId = auth()->user()->restaurant_id;

        $stats = [
            'total_orders' => \App\Models\Order::where('restaurant_id', $restaurantId)->count(),
            'total_revenue' => \App\Models\Order::where('restaurant_id', $restaurantId)->where('status', '!=', 'cancelled')->sum('total'),
            'total_customers' => \App\Models\Reservation::where('restaurant_id', $restaurantId)->distinct('customer_phone')->count('customer_phone'),
            'pending_orders' => \App\Models\Order::where('restaurant_id', $restaurantId)->where('status', 'pending')->count(),
        ];

        $recentOrders = \App\Models\Order::where('restaurant_id', $restaurantId)->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    })->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('menu-items', MenuItemController::class)->except(['show']);
    Route::resource('ingredients', IngredientController::class)->except(['show', 'create', 'edit']);
    Route::resource('orders', OrderController::class)->except(['show', 'edit']);
    Route::resource('tables', TableController::class)->except(['show', 'create', 'edit']);
    Route::resource('reservations', ReservationController::class)->except(['show', 'edit']);
    Route::resource('suppliers', SupplierController::class)->except(['show', 'create', 'edit']);
    Route::resource('purchase-orders', PurchaseOrderController::class)->except(['show', 'edit']);
    Route::patch('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'markReceived'])->name('purchase-orders.receive');
    Route::resource('staff', StaffController::class)->except(['show']);
    Route::resource('shifts', ShiftController::class)->except(['show', 'create', 'edit']);
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('payroll', [PayrollController::class, 'store'])->name('payroll.store');
    Route::patch('payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');
    Route::resource('tax-settings', TaxSettingController::class)->except(['show', 'create', 'edit']);
    Route::resource('discounts', DiscountController::class)->except(['show', 'create', 'edit']);
    Route::resource('expenses', ExpenseController::class)->except(['show', 'create', 'edit']);
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    

    Route::get('/dashboard', function () {
    $restaurantId = auth()->user()->restaurant_id;

    $todayOrders = \App\Models\Order::where('restaurant_id', $restaurantId)
        ->whereDate('created_at', now()->toDateString())
        ->count();

    $pendingOrders = \App\Models\Order::where('restaurant_id', $restaurantId)
        ->where('status', 'pending')
        ->count();

    $freeTables = \App\Models\TableModel::where('restaurant_id', $restaurantId)
        ->where('status', 'free')
        ->count();

    $todayAttendance = \App\Models\StaffAttendance::where('user_id', auth()->id())
        ->whereDate('date', now()->toDateString())
        ->first();

    return view('staff.dashboard', compact('todayOrders', 'pendingOrders', 'freeTables', 'todayAttendance'));
})->name('dashboard');

    Route::resource('orders', StaffOrderController::class)->except(['show', 'destroy', 'edit']);
    Route::get('attendance', [StaffAttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [StaffAttendanceController::class, 'store'])->name('attendance.store');
    Route::resource('tables', StaffTableController::class)->except(['show', 'create', 'edit', 'store', 'destroy']);



    Route::get('reservations', [StaffReservationController::class, 'index'])->name('reservations.index');
Route::get('menu', [StaffMenuController::class, 'index'])->name('menu.index');
Route::get('account', [StaffAccountController::class, 'edit'])->name('account.edit');
Route::put('account', [StaffAccountController::class, 'update'])->name('account.update');
});


Route::get('/', function () {
    return view('welcome');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';