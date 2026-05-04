<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\HeroVideoController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HeroVideoController::class, 'index']);

Route::post('/subscribe', [SubscriberController::class, 'store'])
    ->name('subscribe');

Route::post('/send-newsletter', [NewsletterController::class, 'send'])
    ->name('newsletter.send');    

Route::get('/events', [EventController::class, 'index']);
