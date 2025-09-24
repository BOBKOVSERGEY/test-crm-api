<?php

declare(strict_types=1);

use App\Http\Controllers\V1\Auth\AuthenticatedUserController;
use App\Http\Controllers\V1\Auth\LogoutController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->as('auth:')->group(base_path(
    path: 'routes/api/v1/auth.php'
));

Route::middleware(['auth:sanctum'])->group(static function (): void {
    Route::prefix('orders')->as('orders:')->group(base_path(
        path: 'routes/api/v1/orders.php'
    ));
    Route::prefix('customers')->as('customers:')->group(base_path(
        path: 'routes/api/v1/customers.php'
    ));
    Route::get('/user', AuthenticatedUserController::class);

    Route::post('logout', LogoutController::class)->name('logout');
});

