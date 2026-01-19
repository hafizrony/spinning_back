<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\PublicSpinController;
use App\Http\Controllers\Api\User\UserClientController;
use App\Http\Controllers\Api\User\UserSpinEntryController;
use App\Http\Controllers\Api\Auth\AuthController;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
    Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);
});

Route::prefix('public/c/{slug}')->group(function () {
    // Create/Upsert client by form (client_username + client_phone)
    Route::post('/form', [PublicSpinController::class, 'formUpsertClient']);

    // Verify client credentials (username+phone) and return remaining spins today
    Route::post('/spin/auth', [PublicSpinController::class, 'spinAuth']);

    // Get active spin entries (requires username+phone)
    Route::post('/spin/pool', [PublicSpinController::class, 'spinPool']);

    // Confirm winner (requires username+phone + spin_entry_id)
    Route::post('/spin/confirm', [PublicSpinController::class, 'spinConfirmWinner']);
});

Route::middleware('auth:sanctum')->prefix('user')->group(function () {
    // Clients CRUD (basic)
    Route::get('/clients', [UserClientController::class, 'index']);
    Route::post('/clients', [UserClientController::class, 'store']);
    Route::get('/clients/{client}', [UserClientController::class, 'show']);
    Route::put('/clients/{client}', [UserClientController::class, 'update']);
    Route::delete('/clients/{client}', [UserClientController::class, 'destroy']);

    // Spin entries (manual add)
    Route::post('/clients/{client}/spin-entries', [UserSpinEntryController::class, 'store']);

    // Spin entries CSV import (CSV: title,phone)
    Route::post('/clients/{client}/spin-entries/import', [UserSpinEntryController::class, 'importCsv']);

    // List winners per client
    Route::get('/clients/{client}/winners', [UserClientController::class, 'winners']);
});
