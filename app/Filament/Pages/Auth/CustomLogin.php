<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as baseLogin;
use Illuminate\Contracts\View\View;

class CustomLogin extends baseLogin
{
    public function getView(): string
    {
        return 'filament.pages.auth.login';
    }
}
