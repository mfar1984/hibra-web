<?php

use App\Http\Controllers\PartnerApplicationController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/threat-map', [\App\Http\Controllers\ThreatMapController::class, 'show'])->name('threat-map');

Route::get('/partner/apply', [PartnerApplicationController::class, 'show'])->name('partner.apply');
Route::post('/partner/apply', [PartnerApplicationController::class, 'store'])->middleware('throttle:5,10');

Route::get('/partner/program', [PartnerController::class, 'program'])->name('partner.program');
Route::get('/partner/locator', [PartnerController::class, 'locator'])->name('partner.locator');
Route::view('/partner/kit', 'partner.kit')->name('partner.kit');
Route::view('/partner/training', 'partner.training')->name('partner.training');
