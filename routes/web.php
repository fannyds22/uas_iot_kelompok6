<?php

use App\Http\Controllers\SensorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('monitorkeruhair');
});

//route simpan data sensor
Route::post('/sensor', [SensorController::class, 'sensor']);
//route baca data sensor terbaru (nilai + status)
Route::get('/bacasensor', [SensorController::class, 'bacasensor']);
//route baca status untuk alert
Route::get('/bacastatus', [SensorController::class, 'bacastatus']);
