<?php

namespace App\Filament\Resources\CoaResource\Widgets;

use Filament\Widgets\Widget;

class CoaStylesWidget extends Widget
{
    protected static string $view = 'filament.resources.coa-resource.widgets.coa-styles-widget';
    
    protected int | string | array $columnSpan = 'full';
}
