<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('laboratoriums', LaboratoriumController::class);
