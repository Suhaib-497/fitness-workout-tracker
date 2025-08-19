<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutExerciseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/workouts', [WorkoutController::class, 'index']);        // list all user workouts
    Route::post('/workouts', [WorkoutController::class, 'store']);       // create workout
    Route::get('/workouts/{id}', [WorkoutController::class, 'show']);    // view single workout
    Route::put('/workouts/{id}', [WorkoutController::class, 'update']);  // update workout
    Route::delete('/workouts/{id}', [WorkoutController::class, 'destroy']); // delete workout

    
    Route::get('/workouts/report', [WorkoutController::class, 'report']);
});



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/exercises', [ExerciseController::class, 'index']);       // list all exercises
    Route::post('/exercises', [ExerciseController::class, 'store']);      // create new exercise
    Route::get('/exercises/{id}', [ExerciseController::class, 'show']);   // view single exercise
    Route::put('/exercises/{id}', [ExerciseController::class, 'update']); // update exercise
    Route::delete('/exercises/{id}', [ExerciseController::class, 'destroy']); // delete exercise
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/workouts/{id}/exercises', [WorkoutExerciseController::class, 'store']);   // add exercise to workout
    Route::put('/workouts/{id}/exercises/{exerciseId}', [WorkoutExerciseController::class, 'update']); // update status/notes
    Route::delete('/workouts/{id}/exercises/{exerciseId}', [WorkoutExerciseController::class, 'destroy']); // remove
});

