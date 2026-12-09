<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackupController;

// Home page
Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {

    // Redirect users according to their role
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'super_admin' => redirect()->route('superadmin.dashboard'),
            'admin'       => redirect()->route('admin.dashboard'),
            'staff'       => redirect()->route('staff.dashboard'),
            default       => abort(403),
        };
    })->name('dashboard');

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // SUPER ADMIN DASHBOARD, USER MANAGEMENT AND BACKUP
    Route::middleware('role:super_admin')->group(function () {

        Route::get('/superadmin/dashboard', function () {
            return view('superadmin.dashboard');
        })->name('superadmin.dashboard');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.role');

        // Backup and restore
        Route::get('/backups', [BackupController::class, 'index'])
            ->name('backups.index');

        Route::post('/backups', [BackupController::class, 'store'])
            ->name('backups.store');

        Route::get('/backups/{file}/download', [BackupController::class, 'download'])
            ->name('backups.download');

        Route::post('/backups/{file}/restore', [BackupController::class, 'restore'])
            ->name('backups.restore');

        Route::delete('/backups/{file}', [BackupController::class, 'destroy'])
            ->name('backups.destroy');

        Route::post('/backups/settings', [BackupController::class,'updateSettings'])
        ->name('backups.settings');
    });


    // ADMIN DASHBOARD AND STAFF MANAGEMENT
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/admin/users', function () {
            return view('admin.users', [
                'users' => User::where('role', 'staff')
                    ->orderBy('name')
                    ->get(),
            ]);
        })->name('admin.users');

        Route::post('/admin/users', [UserController::class, 'store'])
            ->name('admin.users.store');
    });


    // STAFF DASHBOARD + OWN AUDIT LOG
    Route::middleware('role:staff')->group(function () {

        Route::get('/staff/dashboard', function () {
            return view('staff.dashboard');
        })->name('staff.dashboard');

        Route::get('/staff/audit-logs', [AuditLogController::class, 'index'])
            ->name('staff.audit-logs');
    });


    // INVENTORY: STAFF + ADMIN + SUPER ADMIN
    Route::resource('items', ItemController::class)->except('show');

    Route::post('items/{item}/checkout', [ItemController::class, 'checkout'])
        ->name('items.checkout');

    Route::post('items/{item}/return', [ItemController::class, 'return'])
        ->name('items.return');

    Route::post('items/{item}/stock-in', [ItemController::class, 'stockIn'])
        ->name('items.stockIn');

    Route::post('items/{item}/stock-out', [ItemController::class, 'stockOut'])
        ->name('items.stockOut');


    // AUDIT LOG (login activity + activity tabs): ADMIN + SUPER ADMIN
    Route::middleware('role:admin,super_admin')
        ->get('activity', [AuditLogController::class, 'all'])
        ->name('activity');


    // CATEGORIES: ADMIN + SUPER ADMIN
    Route::middleware('role:admin,super_admin')->group(function () {

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::patch('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
    });

// BACKUP: ADMIN + SUPER ADMIN
Route::middleware('role:admin,super_admin')->group(function () {

    Route::get('/backup', [BackupController::class, 'index'])
        ->name('backup.index');

    Route::post('/backup', [BackupController::class, 'store'])
        ->name('backup.store');

});

// RESTORE AND BACKUP MANAGEMENT: SUPER ADMIN ONLY
Route::middleware('role:super_admin')->group(function () {

    Route::get('/backup/{backup}/download', [BackupController::class, 'download'])
        ->name('backup.download');

    Route::post('/backup/{backup}/restore', [BackupController::class, 'restore'])
        ->name('backup.restore');

    Route::delete('/backup/{backup}', [BackupController::class, 'destroy'])
        ->name('backup.destroy');

    Route::post('/backup/upload', [BackupController::class, 'upload'])
        ->name('backup.upload');

});

});

require __DIR__.'/auth.php';