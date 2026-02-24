<?php

use App\Http\Controllers\StaticPages\ContactUsController;
use App\Http\Controllers\StaticPages\ThankYouController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('contact-us', [ContactUsController::class, 'index'])->name('static.contact-us');

Route::get('thank-you', [ThankYouController::class, 'index'])->name('static.thank-you');
