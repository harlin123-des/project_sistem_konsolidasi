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
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
