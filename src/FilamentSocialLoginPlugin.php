<?php

namespace Matondojk\FilamentSocialLogin;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;

class FilamentSocialLoginPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-social-login';
    }

    public function register(Panel $panel): void
    {
        FilamentView::registerRenderHook(
            'panels::auth.login.form.after',
            fn (): \Illuminate\Contracts\View\View => view('filament-social-login::socialite-login')
        );
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
