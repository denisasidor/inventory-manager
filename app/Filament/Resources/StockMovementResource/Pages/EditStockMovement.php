<?php

namespace App\Filament\Resources\StockMovementResource\Pages;

use App\Filament\Resources\StockMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStockMovement extends EditRecord
{
    protected static string $resource = StockMovementResource::class;
    public function getTitle(): string{
        return __('messages.edit_stock_movements_title');
    }
    public static function canAccessPage(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->visible(fn () => auth()->user()?->hasRole('admin')),
        ];
    }
}
