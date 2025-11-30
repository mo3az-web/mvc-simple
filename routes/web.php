<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SubscriberController;


Route::get('/', [SubscriberController::class, 'index']);
