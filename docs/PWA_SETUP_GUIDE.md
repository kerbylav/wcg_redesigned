# Complete Laravel PWA Setup Guide

This guide provides step-by-step instructions for setting up a Progressive Web App (PWA) using Laravel 12.x with the `erag/laravel-pwa` package.

## Prerequisites

- Laravel 12.x project
- PHP 8.4+
- HTTPS-enabled domain (required for PWA functionality)
- Composer installed

## Step 1: Install PWA Package

```bash
composer require erag/laravel-pwa
```

## Step 2: Register Service Provider (Laravel 12.x)

Add the PWA service provider to your Laravel 12.x application in `bootstrap/providers.php`:

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    EragLaravelPwa\EragLaravelPwaServiceProvider::class, // Add this line
];
```

## Step 3: Install PWA Files

Run the installation command to publish configuration and assets:

```bash
php artisan erag:install-pwa
```

This command will create:
- `config/pwa.php` - PWA configuration
- `public/manifest.json` - App manifest
- `public/sw.js` - Service worker
- `public/offline.html` - Offline fallback page
- `public/logo.png` - Default app icon

## Step 4: Configure Environment

### 4.1 Update .env File

Set your application URL to HTTPS:

```env
APP_URL=https://yourdomain.com
```

### 4.2 Force HTTPS URLs

Edit `app/Providers/AppServiceProvider.php`:

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS URLs for PWA compatibility
        URL::forceScheme('https');
    }
}
```

## Step 5: Configure PWA Settings

Edit `config/pwa.php` to customize your PWA:

```php
<?php

return [
    'install-button' => true, // Show install button

    'manifest' => [
        'name' => 'Your App Name',
        'short_name' => 'AppName',
        'background_color' => '#ffffff',
        'display' => 'standalone',
        'description' => 'Your app description',
        'theme_color' => '#000000',
        'icons' => [
            [
                'src' => 'logo.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
        ],
    ],

    'debug' => env('APP_DEBUG', false),
    'livewire-app' => false, // Set to true if using Livewire
];
```

## Step 6: Update Manifest

After modifying the configuration, update the manifest file:

```bash
php artisan erag:update-manifest
```

## Step 7: Add PWA Directives to Layout

### 7.1 Add Meta Tags in `<head>`

In your main layout file (e.g., `resources/views/welcome.blade.php` or layout file):

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your App</title>
    
    <!-- PWA Meta Tags -->
    @PwaHead
    
    <!-- Your other head content -->
</head>
```

### 7.2 Add Service Worker Script Before `</body>`

```blade
<body>
    <!-- Your content -->
    
    <!-- PWA Scripts (before closing body tag) -->
    @RegisterServiceWorkerScript
</body>
</html>
```

## Step 8: Add Offline Route (Recommended)

Add a route for the offline page in `routes/web.php`:

```php
Route::get('/offline.html', function () {
    return response()->file(public_path('offline.html'));
});
```

## Step 9: Clear Caches

Clear Laravel caches to ensure all changes are applied:

```bash
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

## Step 10: Customize App Icon (Optional)

Replace the default `public/logo.png` with your app icon:
- Size: 512x512 pixels
- Format: PNG
- Square aspect ratio recommended

## Step 11: Test PWA Functionality

### For Self-Signed Certificates (Development)

If using self-signed certificates, configure Chrome to allow PWA functionality:

#### Option 1: Chrome Flags
1. Navigate to `chrome://flags/`
2. Enable `#unsafely-treat-insecure-origin-as-secure`
3. Add your domain: `https://yourdomain.test`
4. Enable `#allow-insecure-localhost` (if using localhost)
5. Restart Chrome

#### Option 2: Launch Chrome with Flags
```bash
# macOS
/Applications/Google\ Chrome.app/Contents/MacOS/Google\ Chrome \
  --user-data-dir=/tmp/pwa-testing \
  --ignore-certificate-errors \
  --unsafely-treat-insecure-origin-as-secure=https://yourdomain.test

# Windows
"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" \
  --ignore-certificate-errors \
  --unsafely-treat-insecure-origin-as-secure=https://yourdomain.test

# Linux
google-chrome-stable \
  --ignore-certificate-errors \
  --unsafely-treat-insecure-origin-as-secure=https://yourdomain.test
```

### Testing Steps

1. **Visit Your App**: Navigate to your HTTPS domain
2. **Check DevTools**:
   - Open DevTools (F12)
   - Go to **Application** tab
   - Verify **Manifest** section shows your app details
   - Check **Service Workers** section shows registered worker
3. **Test Install**:
   - Look for install button in address bar
   - Check for install prompt (circular button bottom-right)
4. **Test Offline**:
   - DevTools → Network tab → Check "Offline"
   - Refresh page → Should show offline page

## Package Features

The `erag/laravel-pwa` package provides:

### Blade Directives
- `@PwaHead` - Renders PWA meta tags and manifest link
- `@RegisterServiceWorkerScript` - Registers service worker and install prompt

### Artisan Commands
- `php artisan erag:install-pwa` - Install PWA files
- `php artisan erag:update-manifest` - Update manifest.json from config

### Generated Features
- **Service Worker**: Automatic registration with offline support
- **Install Button**: Animated install prompt with app logo
- **Manifest**: Automatic generation from configuration
- **Offline Page**: Fallback page with connection animation

## Troubleshooting

### Common Issues

1. **"No manifest detected"**
   - Ensure `APP_URL` uses HTTPS in `.env`
   - Check `URL::forceScheme('https')` is in AppServiceProvider
   - Clear config cache: `php artisan config:clear`

2. **Service Worker not registering**
   - Verify HTTPS is properly configured
   - Check browser console for errors
   - Ensure `/sw.js` is accessible

3. **Install button not appearing**
   - PWA requires HTTPS (except localhost)
   - Check manifest is valid and accessible
   - Verify service worker is registered

4. **Offline page not working**
   - Add offline route in `routes/web.php`
   - Ensure `/offline.html` returns 200 status

### Browser Requirements

- **Chrome/Edge**: Full PWA support
- **Firefox**: Good PWA support
- **Safari**: Limited PWA support (iOS 11.3+)

## Production Deployment

1. **SSL Certificate**: Obtain valid SSL certificate (Let's Encrypt, commercial)
2. **App Icon**: Use high-quality 512x512 PNG icon
3. **Manifest**: Ensure all URLs are HTTPS
4. **Service Worker**: Test caching strategy
5. **Analytics**: Consider PWA-specific tracking

## Advanced Configuration

### Multiple Icon Sizes
```php
'icons' => [
    [
        'src' => 'icon-192.png',
        'sizes' => '192x192',
        'type' => 'image/png',
    ],
    [
        'src' => 'icon-512.png',
        'sizes' => '512x512',
        'type' => 'image/png',
    ],
],
```

### Custom Display Modes
```php
'display' => 'standalone', // fullscreen, minimal-ui, browser
```

### Background Sync (Advanced)
Extend the service worker for background synchronization and push notifications.

## Resources

- [erag/laravel-pwa Documentation](https://github.com/eramitgupta/laravel-pwa)
- [Laravel URL Generation](https://laravel.com/docs/12.x/urls)
- [PWA Checklist](https://web.dev/pwa-checklist/)
- [Service Worker API](https://developer.mozilla.org/en-US/docs/Web/API/Service_Worker_API)

---

This guide ensures your Laravel PWA is properly configured and functional across different environments and browsers.