<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccessibilityCriterionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\PlaceSearchController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rotas de autenticação
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

// Rotas públicas
Route::get('/criteria', [AccessibilityCriterionController::class, 'index']);
Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/{place}', [PlaceController::class, 'show']);
Route::get('/places/{place}/comments', [CommentController::class, 'index']);
Route::get('/places/nearby', [PlaceSearchController::class, 'searchNearby']);

// Rotas protegidas (Sanctum SPA Authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Places
    Route::post('/places', [PlaceController::class, 'store']);
    Route::post('/places/{place}/images', [ImageController::class, 'storeForPlace']);
    
    // Reviews
    Route::get('/places/{place}/reviews', [ReviewController::class, 'index']);
    Route::post('/places/{place}/reviews', [ReviewController::class, 'store']);
    Route::post('/reviews/{review}/images', [ImageController::class, 'storeForReview']);
    
    // Comments
    Route::post('/reviews/{review}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
    
    // Images
    Route::delete('/images/{image}', [ImageController::class, 'destroy']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/reviews/pending', [ModerationController::class, 'pendingReviews']);
    Route::patch('/reviews/{review}/approve', [ModerationController::class, 'approve']);
    Route::patch('/reviews/{review}/reject', [ModerationController::class, 'reject']);
});
