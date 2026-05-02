<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeBanner extends Widget
{
    protected static string $view = 'filament.widgets.welcome-banner';
    
    // Biar memanjang dari kiri ke kanan (12 kolom)
    protected int | string | array $columnSpan = 'full';

    // Biar muncul di paling atas dashboard
    protected static ?int $sort = -10;
}
