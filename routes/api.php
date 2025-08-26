<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OjolController;

Route::post('/hitung-share-ojol', [OjolController::class, 'hitung']);

