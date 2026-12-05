<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Route;

// Send the home page to the inventory (guests get bounced to /login by the auth middleware)
Route::redirect('/', '/items');

Route::middleware('auth')->group(function () {

    // Breeze sends users here after login, so forward them to the inventory
    Route::get('/dashboard', fn () => redirect()->route('items.index'))->name('dashboard');

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // STAFF + ADMIN + SUPER ADMIN (fine-grained rules are in ItemPolicy)
    Route::resource('items', ItemController::class)->except('show');
    Route::post('items/{item}/checkout', [ItemController::class, 'checkout'])->name('items.checkout');
    Route::post('items/{item}/return', [ItemController::class, 'return'])->name('items.return');

    // ADMIN + SUPER ADMIN
    Route::middleware('role:admin,super_admin')->get('activity', fn () => view('activity', [
        'logs' => ActivityLog::with('user')->latest()->paginate(30),
    ]))->name('activity');

    // SUPER ADMIN ONLY
    Route::middleware('role:super_admin')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    });
});

require __DIR__.'/auth.php';