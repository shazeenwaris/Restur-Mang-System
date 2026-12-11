<?php

use App\Http\Controllers\Api\PublicOrderController;
use Illuminate\Support\Facades\Route;

// Yeh sab rastay "/api/v1/..." ban jate hain. Login ki zaroorat nahi (customers ke liye).
// Note: Next.js server ek hi IP se bulata hai, isliye limit khule dil se rakhi hai.
Route::prefix('v1')->middleware('throttle:300,1')->group(function () {
    Route::get('restaurants/{slug}', [PublicOrderController::class, 'restaurant']);
    Route::post('restaurants/{slug}/orders', [PublicOrderController::class, 'store']);
    Route::get('orders/{code}', [PublicOrderController::class, 'show']);
});
