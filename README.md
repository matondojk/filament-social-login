# Filament Social Login

A beautiful, plug-and-play social login integration for modern Filament PHP panels (v3/v4/v5).
Supports Google, Facebook, GitHub, LinkedIn, and Microsoft OAuth seamlessly, and automatically retrieves user avatars.

## Installation

1. Install the package via composer:
```bash
composer require matondojk/filament-social-login
```

2. Publish the configuration and migration:
```bash
php artisan vendor:publish --tag="filament-social-login-config"
php artisan vendor:publish --tag="filament-social-login-migrations"
```

*(You can also publish views and translations if you want to customize them)*
```bash
php artisan vendor:publish --tag="filament-social-login-views"
php artisan vendor:publish --tag="filament-social-login-translations"
```

3. Run the migrations:
```bash
php artisan migrate
```

4. Prepare your User Model to accept the new fields and display the Avatar:
In `app/Models/User.php`, implement the `HasAvatar` interface:
```php
use Filament\Models\Contracts\HasAvatar;

class User extends Authenticatable implements HasAvatar
{
    protected $fillable = [
        'name', 'email', 'password', 'provider', 'provider_id', 'avatar_url' // <-- add the new fields
    ];

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url;
    }
}
```

5. Register the plugin in your Panel Provider (e.g., `app/Providers/Filament/AdminPanelProvider.php`):
```php
use Matondojk\FilamentSocialLogin\FilamentSocialLoginPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugin(FilamentSocialLoginPlugin::make())
        // ...
}
```

## Configuration

In your `.env` file, you can enable/disable providers and set your credentials. Only enabled providers will be shown on the login screen.

```env
SOCIAL_LOGIN_REDIRECT=/admin

SOCIAL_LOGIN_GOOGLE_ENABLED=true
SOCIAL_LOGIN_FACEBOOK_ENABLED=false
SOCIAL_LOGIN_GITHUB_ENABLED=true
SOCIAL_LOGIN_LINKEDIN_ENABLED=false
SOCIAL_LOGIN_MICROSOFT_ENABLED=false

GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

Add your other keys similarly in `config/services.php` as per Laravel Socialite docs!

## Microsoft & LinkedIn Support
This package relies on Laravel Socialite natively for Google, Facebook and GitHub.
For Microsoft and LinkedIn OpenID, be sure to install the community providers if you need them:
`composer require socialiteproviders/microsoft socialiteproviders/linkedin-openid`

## License
MIT
