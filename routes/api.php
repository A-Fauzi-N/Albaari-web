<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonasiApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/donasi', [DonasiApiController::class, 'getDonasi']);
    Route::get('/kegiatan', [DonasiApiController::class, 'getKegiatan']);
    Route::get('/kegiatan/{id}', [DonasiApiController::class, 'getKegiatanDetail']);
    Route::get('/jenis-donasi', [DonasiApiController::class, 'getJenisDonasi']);
    Route::get('/statistik', [DonasiApiController::class, 'getStatistik']);
});
