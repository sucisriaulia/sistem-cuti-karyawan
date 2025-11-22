<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\Leader\LeaderApprovalController;
use App\Http\Controllers\HRD\HRDApprovalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    
    // DASHBOARD - semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PROFILE - semua role
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==================== ADMIN ROUTES ====================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        
        // User Management
        Route::resource('users', UserController::class);
        
        // Division Management
        Route::resource('divisions', DivisionController::class);
        Route::post('divisions/{division}/add-member', [DivisionController::class, 'addMember'])
            ->name('divisions.add-member');
        Route::delete('divisions/{division}/remove-member/{user}', [DivisionController::class, 'removeMember'])
            ->name('divisions.remove-member');
    });

    // ==================== KARYAWAN & KETUA DIVISI ROUTES ====================
    Route::middleware('role:karyawan,ketua_divisi')->group(function () {
        
        // Leave Request Management
        Route::resource('leave-requests', LeaveRequestController::class);
        Route::post('leave-requests/{leaveRequest}/cancel', [LeaveRequestController::class, 'cancel'])
            ->name('leave-requests.cancel');
    });

    // ==================== KETUA DIVISI ROUTES ====================
    Route::middleware('role:ketua_divisi')->prefix('leader')->name('leader.')->group(function () {
        
        // Approval Management
        Route::get('approvals', [LeaderApprovalController::class, 'index'])
            ->name('approvals.index');
        Route::post('approvals/{leaveRequest}/approve', [LeaderApprovalController::class, 'approve'])
            ->name('approvals.approve');
        Route::post('approvals/{leaveRequest}/reject', [LeaderApprovalController::class, 'reject'])
            ->name('approvals.reject');
    });

    // ==================== HRD ROUTES ====================
    Route::middleware('role:hrd')->prefix('hrd')->name('hrd.')->group(function () {
        
        // Final Approval Management
        Route::get('approvals', [HRDApprovalController::class, 'index'])
            ->name('approvals.index');
        Route::post('approvals/{leaveRequest}/approve', [HRDApprovalController::class, 'approve'])
            ->name('approvals.approve');
        Route::post('approvals/{leaveRequest}/reject', [HRDApprovalController::class, 'reject'])
            ->name('approvals.reject');
        Route::post('approvals/bulk-approve', [HRDApprovalController::class, 'bulkApprove'])
            ->name('approvals.bulk-approve');
    });
});

require __DIR__.'/auth.php';