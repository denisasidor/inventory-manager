<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BestSellingItemsChart;
use App\Filament\Widgets\CompanyStats;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    public static function getNavigationLabel(): string
    {
        return __('messages.dashboard_title');
    }
    public function getTitle(): string
    {
        return __('messages.dashboard_title');
    }

    protected static string $view = 'filament.pages.dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            CompanyStats::class,
            BestSellingItemsChart::class,
        ];
    }
    public static function canView(): bool
    {
        return true;
    }


    public static function getSlug(): string
    {
        return 'dashboard';
    }

}
