<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Panel;
use Filament\Support\Colors\Color;

class PanelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
      $this->app->resolving(Panel::class, function (Panel $panel) {
            $panel
                ->colors([
                    'primary' => Color::hex('#2D3A75'), // warna branding kamu
                ])
                ->brandLogo(asset('images/logo.png')) // logo instansi kamu
                ->brandName('Sistem Konsolidasi');    // nama aplikasi
        });

    }
}
