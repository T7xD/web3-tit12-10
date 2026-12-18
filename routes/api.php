<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentControllers;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//ดึงข้อมูลนักเรียนทั้งหมด
Route::get('/students',[StudentControllers::class,'index']);

Route::get('/students/{id}',[StudentControllers::class,'show']);

Route::post('/students',[StudentControllers::class,'store']);

Route::put('/students/{student}',[StudentControllers::class,'update']);

Route::delete('/students/{student}',[StudentControllers::class,'delete']);
