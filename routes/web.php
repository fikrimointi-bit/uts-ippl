<?php

use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ScheduleController::class, 'index'])->name('schedule.index');
Route::post('/', [ScheduleController::class, 'generate'])->name('schedule.generate');
