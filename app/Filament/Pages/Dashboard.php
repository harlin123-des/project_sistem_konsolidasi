<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    /**
     * Method ini adalah kunci.
     * Ia memberi tahu Filament bahwa "wadah" dashboard memiliki 12 kolom.
     * Sehingga widget dengan span 6 + 6 bisa duduk berdampingan.
     */
    public function getColumns(): int | string | array
    {
        return 12;
    }

    // 1. TAMBAHKAN INI: Untuk menghapus tulisan "Dashboard" di bagian atas
    public function getHeading(): string
    {
        return '';
    }
}