<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\empcontroller;

Route::post('/employee/store', [empcontroller::class, 'store']);
Route::get('/employee/list', [empcontroller::class, 'index']);
Route::post('/login', [empcontroller::class, 'login']);
Route::get('/departments', [empcontroller::class, 'departments']);
Route::get('/report-heads/{dept_id}', [empcontroller::class, 'reportHeads']);