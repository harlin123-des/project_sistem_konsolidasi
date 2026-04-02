<?php
namespace App\Filament\Resources\PeriodeResource\Widgets\PeriodeQuickInfo;

use Filament\Widgets\Widget;

class PeriodeQuickInfo extends Widget
{
   protected static string $view = 'vendor.filament-panels.widgets.periode-quickinfo';
    // Mengatur agar widget ini memanjang penuh (full width)
    protected int | string | array $columnSpan = 'full';
}