<?php

use App\Interfaces\Http\Controllers\SentryDemoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('/dev/sentry-test', SentryDemoController::class)
    ->middleware('throttle:6,1');
