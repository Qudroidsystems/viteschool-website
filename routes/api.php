<?php

use App\Http\Controllers\Api\ConsoleController;
use App\Http\Middleware\VerifyConsole;
use Illuminate\Support\Facades\Route;

// The Viteschool console manages the website through this one signed address.
Route::post('console/site', ConsoleController::class)->middleware(['throttle:240,1', VerifyConsole::class]);
