<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillingController;

Route::get('/generate', [BillingController::class, 'generate']);

Route::get('/', function () {
    return view('welcome');
});
