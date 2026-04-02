<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Support\HtmlString;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Facades\Filament;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\StatusChart;
use App\Filament\Widgets\DashboardLists;

class AkuntansiPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('akuntansi')
            ->path('akuntansi')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->colors([

                'primary' => Color::Amber,
            /*TAMBAHAN UNTUK CUSTOM WARNA SESUAI LOGO*/

                'primary' => Color::Blue,

            ])
            ->brandName('UPTD LAB ESDM')
            ->brandLogo(fn () => new \Illuminate\Support\HtmlString('
    <div class="flex items-center gap-3">
        <img src="' . asset('images/logo/logo esdm.png') . '" alt="Logo" style="height: 3.5rem;">
       <div class="flex flex-col justify-center">
           <span class="font-branding text-sm font-extrabold uppercase tracking-wider text-white" style="line-height: 1.1; font-family: \'Montserrat\', sans-serif;">
                UPTD ESDM
            </span>
        </div>
    </div>
'))
/* Hapus atau komentari brandLogoHeight karena sudah diatur manual di dalam style img di atas */
// ->brandLogoHeight('3.5rem')

            ->colors([
            'primary' => '#122370', /* WARNA BUTTON LOGO NEW8 */
            'info' => Color::Red,
            ])
            ->navigationGroups([
                'Masterdata',
                'Laporan',
            ])

        /*Satukan semua CSS disini*/
        ->renderHook(
        'panels::head.end',
        fn () => new \Illuminate\Support\HtmlString('
        <style>
            /* === TOPBAR / NAVBAR === */
            /* 2. KHUSUS AREA LOGO AGAR TETAP NAVY SAAT DI-SCROLL */
            .fi-sidebar-header {
                background-color: #122370 !important;
            }
                    
            /* === TABEL bagian atas kolomm === */
            .fi-ta thead tr {
                background-color: #122370!important;
            }
            .fi-ta thead th {
                color: white !important;
                border-bottom: none !important;
            }
          
            .fi-ta thead th svg {
                color: white !important;
            }
            .fi-ta tbody tr {
                background-color: #f9f9f9 !important;
            }
            .fi-ta tbody tr:nth-child(even) {
                background-color: #ceeefc !important; /* Warna merah muda untuk baris genap */
            }
            .fi-ta tbody tr:hover {
                background-color: #99bdce !important; /* Hover warna merah muda TABEL */
            }
                .filament-tables-header-cell {
                color: #FFFFFF !important; /* teks putih */
                background-color: #1E2A38; /* navy gelap */
            }

            /* === SIDEBAR BAGIAN KIRI (DASHBOARD MASTER DATA, LAPORAN DLL === */
            /* Background sidebar */
            aside.fi-sidebar {
                background-color: #122370 !important;
            }

            /* Paksa semua text & icon dalam sidebar jadi putih */
            aside.fi-sidebar .fi-sidebar-item * {
                color: #ffffff !important;
                fill: #ffffff !important;
            }
            /* HOVER (paksa semua layer dalam item berubah) */
            aside.fi-sidebar .fi-sidebar-item:hover,
            aside.fi-sidebar .fi-sidebar-item:hover * {
                background-color: #2D3A75 !important;
            }

            /* ACTIVE */
            aside.fi-sidebar .fi-sidebar-item.fi-active,
            aside.fi-sidebar .fi-sidebar-item.fi-active * {
                background-color: #2D3A75 !important;
            }

            /* --- Tambahkan ini di dalam tag <style> --- */
            /* === untuk label grup sidebar menjadi putih warnany (masterdata, data proses) === */
            .fi-sidebar-group-label {
                color: #d6dae1 !important; /* Warna abu-abu sangat terang */
                font-weight: 700 !important;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.75rem !important;
                margin-bottom: 0.5rem;
            }
            /*---------------------------------------*/

            /* === KONTEN UTAMA LAYAR YANG BESAR === */
            .fi-main,
            .fi-content,
            .fi-body {
                background-color: #fefefe !important;
                min-height: 100vh;
            }
            .fi-main > div {
                padding: 1rem;
            }

            /* Mengubah warna teks header tabel menjadi putih */
                    .fi-ta-header-cell-label {
                        color: white !important;
                    }

            /* Opsional: Jika ingin membuat teks lebih tegas/bold */
                    .fi-ta-header-cell-label {
                        font-weight: 600;
                        letter-spacing: 0.025em;
                    }
        </style>

      
    ')
)


            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // Ganti Pages\Dashboard::class bawaan dengan path file buatan kita
                \App\Filament\Pages\Dashboard::class,
                //Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widget bawaan (opsional, bisa dihapus jika ingin persis seperti Figma)
                //Widgets\AccountWidget::class,  9BAGIAN WELCOME DIDASHBOARD)
                
                // Widget buatanmu (Panggil satu kali saja dengan path lengkap)
                \App\Filament\Widgets\StatsOverview::class, // Ini yang full width
                \App\Filament\Widgets\StatusChart::class,    // Ini yang span 6
                \App\Filament\Widgets\StatusLaporan::class,  // Ini yang span 6
            ])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString('
                    <style>
                        .fi-layout, .fi-main, .fi-main-ctn, .fi-topbar, .fi-content, body { 
                            background-color: #f0f7ff !important; 
                        }
                        .fi-sidebar, 
                        .fi-sidebar-header, 
                        .fi-sidebar-footer,
                        .fi-sidebar-nav { 
                            background-color: #fefce8 !important; 
                        }

                        /* GLOBAL TABLE CUSTOMIZATION */
                        .fi-ta-content {
                            max-height: 500px !important;
                            overflow-y: auto !important;
                        }
                        .fi-ta-table thead {
                            position: sticky !important;
                            top: 0 !important;
                            z-index: 10 !important;
                            background-color: #3b7a85 !important;
                        }
                        .fi-ta-table thead th {
                            background-color: #3b7a85 !important;
                            color: white !important;
                        }
                        .fi-ta-row:nth-child(odd) {
                            background-color: #fdf6e3 !important;
                        }
                        .fi-ta-row:nth-child(even) {
                            background-color: #e8f4f8 !important;
                        }
                        .fi-ta-row:hover {
                            background-color: #d1e9ff !important;
                        }
                        .fi-ta-row.is-clicked {
                            background-color: #fde68a !important;
                            border-left: 4px solid #d97706 !important;
                        }
                    </style>
                '),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString('
                    <script>
                        document.addEventListener("click", function (e) {
                            const row = e.target.closest(".fi-ta-row");
                            if (row) {
                                document.querySelectorAll(".fi-ta-row").forEach(r => r.classList.remove("is-clicked"));
                                row.classList.add("is-clicked");
                            }
                        });
                    </script>
                '),
            )
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
