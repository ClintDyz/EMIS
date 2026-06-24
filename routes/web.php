<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\EquipmentCategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentAssignmentController;
use App\Http\Controllers\MaintenanceScheduleController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\CalibrationController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\DisposalController;
use App\Http\Controllers\UtilizationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('offices', OfficeController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('equipment-categories', EquipmentCategoryController::class);
    Route::resource('equipments', EquipmentController::class);
    Route::resource('assignments', EquipmentAssignmentController::class);
    Route::resource('maintenance-schedules', MaintenanceScheduleController::class);
    Route::resource('maintenance-records', MaintenanceRecordController::class);
    Route::resource('calibrations', CalibrationController::class);
    Route::resource('inspections', InspectionController::class);
    Route::resource('repairs', RepairController::class);
    Route::resource('transfers', TransferController::class);
    Route::resource('disposals', DisposalController::class);
    Route::resource('utilizations', UtilizationController::class);
    Route::resource('documents', DocumentController::class);
    Route::resource('notifications', NotificationController::class)->only(['index', 'show']);
    Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);
});

require __DIR__.'/auth.php';
