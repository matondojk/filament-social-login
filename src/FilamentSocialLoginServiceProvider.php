<?php

namespace Matondojk\FilamentSocialLogin;

use Illuminate\Support\ServiceProvider;

class FilamentSocialLoginServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/filament-social-login.php', 'filament-social-login');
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
