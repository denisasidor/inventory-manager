<?php

namespace App\Filament\Resources\StockMovementResource\Pages;

use App\Filament\Resources\StockMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockMovements extends ListRecords
{
    protected static string $resource = StockMovementResource::class;
    public function getTitle(): string{
        return __('messages.list_stock_movements_title');
    }
    public static function canAccessPage(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->visible(fn () => auth()->user()?->hasRole('admin')),
        ];
    }
}
