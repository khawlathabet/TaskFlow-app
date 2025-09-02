<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjetController; 


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::delete('logout',[UserController::class,'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function()
{

    Route::post('/profile',[ProfileController::class,'store']);
    Route::get('/profile/{id}',[ProfileController::class,'show']);
    Route::put('/profile/{id}',[ProfileController::class,'update']);


    Route::get('user/{id}/profile',[UserController::class,'getProfile']);
    Route::get('/user/{id}/tasks',[UserController::class,'getUserTasks']);

    Route::get('/task/ordered',[TaskController::class,'getTasksByPriority']);

    Route::apiResource('tasks',TaskController::class);

    Route::get('task/all',[TaskController::class,'getAllTasks'])->middleware('CheckUser');

    Route::get('/task/{id}/user',[TaskController::class,'getTaskUser']);
    Route::post('/tasks/{taskId}/projets',[TaskController::class,'addProjetsToTask']);
    Route::get('/tasks/{taskId}/projets',[TaskController::class,'getTaskProjets']);
    Route::get('/projets/{projetId}/tasks',[ProjetController::class,'getProjetTasks']);
});