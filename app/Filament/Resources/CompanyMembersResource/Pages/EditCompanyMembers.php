<?php

namespace App\Filament\Resources\CompanyMembersResource\Pages;

use App\Filament\Resources\CompanyMembersResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyMembers extends EditRecord
{
    protected static string $resource = CompanyMembersResource::class;
    public function getTitle(): string{
        return __('messages.edit_company_members_title');
    }
    protected function getHeaderActions(): array
    {

        return [
            Actions\DeleteAction::make(),
        ];
    }
}
