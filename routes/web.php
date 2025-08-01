<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('apply'); // Direct homepage to form
});

Route::post('/apply', [ApplicationController::class, 'apply'])->name('apply');
