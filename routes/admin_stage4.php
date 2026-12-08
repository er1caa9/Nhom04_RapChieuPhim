<?php

use App\Http\Controllers\Admin\ManagementController;
use Illuminate\Support\Facades\Route;

Route::get('bookings', [ManagementController::class, 'bookings'])
    ->name('bookings.index');

Route::get('bookings/{booking}', [ManagementController::class, 'bookingShow'])
    ->name('bookings.show');

Route::get('payments', [ManagementController::class, 'payments'])
    ->name('payments.index');

Route::get('users', [ManagementController::class, 'users'])
    ->name('users.index');

Route::patch('users/{user}/status', [ManagementController::class, 'userStatus'])
    ->name('users.status');

Route::get('revenue', [ManagementController::class, 'revenue'])
    ->name('revenue.index');