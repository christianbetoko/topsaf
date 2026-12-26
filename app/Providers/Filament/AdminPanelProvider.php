<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Http\Controllers\Filament\ExportContactMessagesPdfController;
use App\Http\Controllers\Filament\ExportExcelController;
use App\Http\Controllers\Filament\ExportPdfController;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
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
            ->brandName('TOP SANTÉ FUKANG')
            ->brandLogo(asset('assets/img/topsaf.svg'))
            ->darkModeBrandLogo(asset('assets/img/topsaf-dark.svg'))
            ->brandLogoHeight('3.2rem')
            ->favicon(asset('assets/img/topsaf.svg'))
            ->colors([
                'primary' => Color::hex('#0348ad'),
                'success' => Color::hex('#00a856'),
            ])
            ->navigationGroups([
                NavigationGroup::make()->label('Site & identité'),
                NavigationGroup::make()->label('Contenus'),
                NavigationGroup::make()->label('Activités'),
                NavigationGroup::make()->label('Catalogue'),
                NavigationGroup::make()->label('Contacts & adresses'),
                NavigationGroup::make()->label('Inscriptions'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->authenticatedRoutes(function (Panel $panel): void {
                Route::get('/contact-messages/export-pdf', ExportContactMessagesPdfController::class)
                    ->name('contact-messages.export-pdf');
                Route::get('/exports/rapport', [ExportPdfController::class, 'report'])->name('report');
                Route::get('/exports/{type}/excel', ExportExcelController::class)->name('export-excel');
                Route::get('/exports/{type}', ExportPdfController::class)->name('export');
            })
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
