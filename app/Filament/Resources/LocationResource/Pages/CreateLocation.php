<?php

namespace App\Filament\Resources\LocationResource\Pages;

use App\Filament\Resources\LocationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLocation extends CreateRecord
{
    public function getTitle(): string{
        return __('messages.create_locations_title');
    }
    protected static string $resource = LocationResource::class;
}
