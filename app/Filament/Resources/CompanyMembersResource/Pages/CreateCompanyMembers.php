<?php

namespace App\Filament\Resources\CompanyMembersResource\Pages;

use App\Filament\Resources\CompanyMembersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCompanyMembers extends CreateRecord
{
    public function getTitle(): string{
        return __('messages.create_company_members_title');
    }
    protected static string $resource = CompanyMembersResource::class;
}
