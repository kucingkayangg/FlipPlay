<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
Route::prefix('auth')->group(function () {
 Route::post('register',[AuthController::class,'register'])->middleware('throttle:10,1');
 Route::post('login',[AuthController::class,'login'])->middleware('throttle:15,1');
 Route::middleware('auth:api')->group(function () {
  Route::get('me',[AuthController::class,'me']);
  Route::post('logout',[AuthController::class,'logout']);
 });
});
Route::apiResource('media',MediaController::class)->only(['index','show'])->parameters(['media'=>'media']);
Route::middleware('auth:api')->group(function () {
 Route::apiResource('ratings', RatingController::class)->only(['index','store','update','destroy']);
 Route::middleware('role:creator')->group(function () {
  Route::prefix('creator')->name('creator.')->group(function () {
   Route::apiResource('media',MediaController::class)->parameters(['media'=>'media']);
  });
  // Preserve old Modul 4 write endpoints, now protected.
  Route::apiResource('media',MediaController::class)->except(['index','show'])->parameters(['media'=>'media']);
  Route::get('users',[UserController::class,'index']);
  Route::post('users',[UserController::class,'store']);
 });
 Route::middleware('owner')->group(function () {
  Route::get('users/{user}',[UserController::class,'show']);
  Route::post('users/{user}/collection',[UserController::class,'addToCollection']);
  Route::delete('users/{user}/collection/{media}',[UserController::class,'removeFromCollection']);
 });
});
