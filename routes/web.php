<?php

use Illuminate\Support\Facades\Route;
use Matondojk\FilamentSocialLogin\Http\Controllers\SocialLoginController;

Route::middleware('web')->group(function () {
    Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])->name('socialite.redirect');
    Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('socialite.callback');
});
