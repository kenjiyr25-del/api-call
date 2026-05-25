<?php
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;
//get
Route::get('/students', [StudentsController::class, 'index']);
Route::get('/students/{id}', [StudentsController::class, 'show']);

//post
Route::post('/students', [StudentsController::class, 'store']);

//put
Route::put('/students/{id}', [StudentsController::class, 'update']);

//patch
Route::patch('/students/{id}', [StudentsController::class, 'patch']);

//delete
Route::delete('/students', [StudentsController::class, 'destroyAll']);
Route::delete('/students/{id}', [StudentsController::class, 'destroy']);