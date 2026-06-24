<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WatchListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function() {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function(){
    //Watch List
    Route::get('/watchlist', [WatchListController::class,'index'])->name('watchlist.index');
    Route::post('/watchlist', [WatchListController::class,'store'])->name('watchlist.store');
    Route::get('/watchlist/{watchListItem}', [WatchListController::class,'show'])->name('watchlist.show');
    Route::delete('/watchlist/{watchListItem}', [WatchListController::class,'destroy'])->name('watchlist.delete');
    Route::put('/watchlist/{watchListItem}', [WatchListController::class,'update'])->name('watchlist.update');
});
