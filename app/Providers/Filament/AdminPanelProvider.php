<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => [
                    50 => '246, 243, 252',
                    100 => '237, 230, 249',
                    200 => '220, 205, 242',
                    300 => '202, 179, 235',
                    400 => '185, 154, 228',
                    500 => '145, 90, 212',
                    600 => '139, 76, 216',
                    700 => '111, 61, 173',
                    800 => '83, 46, 130',
                    900 => '56, 30, 86',
                    950 => '28, 15, 43',
                ],
            ])
            ->brandName('Barujari')
            ->brandLogo(asset('images/logo-barujari.png'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/fav-barujari.png'))
            ->maxContentWidth('full')
            ->sidebarWidth('16rem')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                \App\Filament\Widgets\BlogStatsOverview::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn (): string => \Illuminate\Support\Facades\Blade::render('
                    <style>
                        /* Target seluruh kontainer sidebar dan elemen di dalamnya */
                        .fi-sidebar,
                        .fi-sidebar-nav,
                        .fi-sidebar-header,
                        .fi-sidebar-footer,
                        .fi-sidebar section,
                        aside.fi-sidebar {
                            background-color: var(--primary-600) !important;
                        }
                        
                        /* Ubah warna teks & icon menjadi putih */
                        .fi-sidebar .fi-sidebar-item-label,
                        .fi-sidebar .fi-sidebar-item-icon,
                        .fi-sidebar .fi-sidebar-group-label,
                        .fi-sidebar .fi-sidebar-header {
                            color: white !important;
                        }
                        
                        /* State aktif & hover */
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-button,
                        .fi-sidebar-item.fi-active > a {
                            background-color: rgba(255, 255, 255, 0.2) !important;
                        }
                        .fi-sidebar-item-button:hover,
                        .fi-sidebar a:hover {
                            background-color: rgba(255, 255, 255, 0.1) !important;
                        }

                        /* Tinggi default untuk editor teks (RichEditor) */
                        .trix-editor,
                        .fi-fo-rich-editor-editor,
                        .ProseMirror {
                            min-height: 400px !important;
                        }
                    </style>
                ')
            );
    }
}
