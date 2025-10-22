<?php
use Illuminate\Support\Facades\Route;

Route::prefix('vendor')->group(function () {
    Route::get('/', function () {
        return view('vendor.dashboard');
    });
});
