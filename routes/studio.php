<?php

use App\Http\Controllers\Studio\SeoController;
use App\Http\Controllers\Studio\TextsController;
use Illuminate\Support\Facades\Route;

// Site texts: part of the dashboard, already behind its login.
Route::view('/', 'studio.app')->name('home');

Route::prefix('api')->group(function () {
    Route::get('seo', [SeoController::class, 'index']);
    Route::get('seo/page', [SeoController::class, 'show']);
    Route::post('seo/save', [SeoController::class, 'save']);
    Route::get('pages', [TextsController::class, 'pages']);
    Route::get('texts', [TextsController::class, 'index']);
    Route::post('texts/lookup', [TextsController::class, 'lookup']);
    Route::post('texts/save', [TextsController::class, 'save']);
    Route::post('texts/restore', [TextsController::class, 'restore']);
    Route::get('changes', [TextsController::class, 'changes']);
    Route::post('changes/publish', [TextsController::class, 'publish']);
    Route::post('changes/discard', [TextsController::class, 'discard']);
    Route::get('history', [TextsController::class, 'history']);
});
