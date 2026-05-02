<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public ?string $site_logo; // Tambahkan ini
    public string $site_name;
    public string $site_address;
    public string $chief_name;
    public string $chief_nip;
    public string $chief_position;
    public string $treasurer_name;
    public string $treasurer_nip;

    public static function group(): string
    {
        return 'general';
    }
}