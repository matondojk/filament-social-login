<?php

namespace Matondojk\FilamentSocialLogin;

use Illuminate\Support\ServiceProvider;

class FilamentSocialLoginServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/filament-social-login.php', 'filament-social-login');

        // Dynamically inject Socialite configuration se o programador não o tiver no services.php
        config([
            'services.google' => config('services.google', [
                'client_id' => env('GOOGLE_CLIENT_ID'),
                'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
            ]),
            'services.facebook' => config('services.facebook', [
                'client_id' => env('FACEBOOK_CLIENT_ID'),
                'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
                'redirect' => env('FACEBOOK_REDIRECT_URI', env('APP_URL') . '/auth/facebook/callback'),
            ]),
            'services.github' => config('services.github', [
                'client_id' => env('GITHUB_CLIENT_ID'),
                'client_secret' => env('GITHUB_CLIENT_SECRET'),
                'redirect' => env('GITHUB_REDIRECT_URI', env('APP_URL') . '/auth/github/callback'),
            ]),
            'services.linkedin-openid' => config('services.linkedin-openid', [
                'client_id' => env('LINKEDIN_CLIENT_ID'),
                'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
                'redirect' => env('LINKEDIN_REDIRECT_URI', env('APP_URL') . '/auth/linkedin-openid/callback'),
            ]),
            'services.microsoft' => config('services.microsoft', [
                'client_id' => env('MICROSOFT_CLIENT_ID'),
                'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
                'redirect' => env('MICROSOFT_REDIRECT_URI', env('APP_URL') . '/auth/microsoft/callback'),
                'tenant' => env('MICROSOFT_TENANT_ID', 'common'),
            ]),
        ]);
    }

    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'filament-social-login');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'filament-social-login');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/filament-social-login.php' => config_path('filament-social-login.php'),
            ], 'filament-social-login-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/filament-social-login'),
            ], 'filament-social-login-views');

            $this->publishes([
                __DIR__ . '/../resources/lang' => resource_path('lang/vendor/filament-social-login'),
            ], 'filament-social-login-translations');
            
            $this->publishes([
                __DIR__.'/../database/migrations/create_social_login_fields_on_users_table.php.stub' => database_path('migrations/'.date('Y_m_d_His', time()).'_create_social_login_fields_on_users_table.php'),
            ], 'filament-social-login-migrations');
        }
    }
}
