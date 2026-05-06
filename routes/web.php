<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeluhanController;

Route::resource('/keluhan', KeluhanController::class);

Route::get('/' ,[KeluhanController::class, 'show'])->name('lapor');

Route::get('/kesah/detail/{id}', [KeluhanController::class, 'detail'])->name('keluhan.detail');