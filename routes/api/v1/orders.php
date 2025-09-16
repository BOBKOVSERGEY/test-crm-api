<?php

declare(strict_types=1);

use App\Http\Controllers\V1\Orders\IndexController;
use App\Http\Controllers\V1\Orders\StatsController;
use App\Http\Controllers\V1\Orders\StoreController;
use Illuminate\Support\Facades\Route;


Route::get('/', IndexController::class)
    ->name('index')
    ->middleware('role:manager');
Route::post('/', StoreController::class)
    ->name('store')
    ->middleware('role:operator');
