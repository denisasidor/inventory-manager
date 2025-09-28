<?php

namespace App\Filament\Resources\ItemResource\Pages;

use App\Filament\Resources\ItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListItems extends ListRecords
{
    protected static string $resource = ItemResource::class;
    public function getTitle(): string{
        return __('messages.list_items_title');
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
