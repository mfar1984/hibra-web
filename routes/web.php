<?php

use App\Http\Controllers\PartnerApplicationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/partner/apply', [PartnerApplicationController::class, 'show'])->name('partner.apply');
Route::post('/partner/apply', [PartnerApplicationController::class, 'store'])->middleware('throttle:5,10');
