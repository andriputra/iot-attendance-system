<?php 

use App\Http\Controllers\AttendanceController;

Route::post('/checkin', [AttendanceController::class, 'checkin']);
Route::get('/attendances', [AttendanceController::class, 'index']);