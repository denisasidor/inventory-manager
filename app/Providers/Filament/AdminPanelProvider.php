<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Register;
use App\Filament\Resources\CompanyInvitationResource;
use App\Filament\Pages\UserActivityLog;
use App\Filament\Resources\CompanyMembersResource;
use App\Filament\Resources\ItemResource;
use App\Filament\Resources\LocationResource;
use App\Filament\Resources\StockMovementResource;
use App\Filament\Resources\StockResource;
use App\Filament\Widgets\CompanyStats;
use App\Filament\Widgets\LowStockAlertWidget;
use Filament\Pages\Dashboard;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\{
    Authenticate,
    AuthenticateSession,
    DisableBladeIconComponents,
    DispatchServingFilamentEvent
};

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('')
            ->login()
            ->registration(Register::class)
            ->brandLogo(fn () => view('filament.admin.logo'))
            ->colors([
                'primary' => Color::Blue,
            ])
            ->pages([
                \App\Filament\Pages\Dashboard::class,
                UserActivityLog::class,
            ])
            ->homeUrl('/dashboard')
            ->resources([
                CompanyInvitationResource::class,
                CompanyMembersResource::class,
                ItemResource::class,
                StockMovementResource::class,
                LocationResource::class,
                StockResource::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Company'),

                NavigationGroup::make()
                    ->label('Inventory'),

                NavigationGroup::make()
                    ->label('Monitoring'),
            ])
            ->widgets([
                AccountWidget::class,
                CompanyStats::class,
                \App\Filament\Widgets\BestSellingItemsChart::class,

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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
