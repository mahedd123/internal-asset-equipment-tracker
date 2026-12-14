<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\MaintenanceRecordController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin Routes
    Route::middleware('admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('/admin/assets', AssetController::class)
            ->names('admin.assets');

        Route::resource('/admin/employees', EmployeeController::class)
            ->names('admin.employees');

                // Asset Assignment Routes
        Route::get('/admin/assignments', [AssetAssignmentController::class, 'index'])
            ->name('admin.assignments.index');

        Route::get('/admin/assignments/create', [AssetAssignmentController::class, 'create'])
            ->name('admin.assignments.create');

        Route::post('/admin/assignments', [AssetAssignmentController::class, 'store'])
            ->name('admin.assignments.store');

        Route::post('/admin/assignments/{assignment}/return', [AssetAssignmentController::class, 'returnAsset'])
            ->name('admin.assignments.return');

                // Maintenance Routes
        Route::get('/admin/maintenance', [MaintenanceRecordController::class, 'index'])
            ->name('admin.maintenance.index');

        Route::get('/admin/maintenance/create', [MaintenanceRecordController::class, 'create'])
            ->name('admin.maintenance.create');

        Route::post('/admin/maintenance', [MaintenanceRecordController::class, 'store'])
            ->name('admin.maintenance.store');

        Route::patch('/admin/maintenance/{maintenance}/status', [MaintenanceRecordController::class, 'updateStatus'])
            ->name('admin.maintenance.status');

    });

    Route::get('/employee/dashboard', function () {
    abort_unless(auth()->user()->role === 'employee', 403);

    $employee = \App\Models\Employee::where(
        'email',
        auth()->user()->email
    )->with([
        'assignments' => function ($query) {
            $query->whereNull('returned_at')
                ->with('asset.category', 'asset.location');
        }
    ])->first();

    return view('employee.dashboard', compact('employee'));
})->name('employee.dashboard');

    

});