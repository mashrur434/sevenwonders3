<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\HeroVideoController;



Route::get('/', [HeroVideoController::class, 'index']);

Route::get('/blogs/{blog}', [BlogController::class, 'show'])
    ->name('blogs.show');

Route::post('/subscribe', [SubscriberController::class, 'store'])
    ->name('subscribe');

Route::post('/send-newsletter', [NewsletterController::class, 'send'])
    ->name('newsletter.send');
