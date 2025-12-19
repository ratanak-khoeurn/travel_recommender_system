<?php
use App\Http\Controllers\Api\DestinationController;

Route::post('/recommend', [DestinationController::class, 'recommend']);
