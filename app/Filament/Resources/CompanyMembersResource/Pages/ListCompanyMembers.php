<?php

namespace App\Filament\Resources\CompanyMembersResource\Pages;

use App\Models\User;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\CompanyMembersResource;
use Illuminate\Database\Eloquent\Builder;

class ListCompanyMembers extends ListRecords
{
    protected static string $resource = CompanyMembersResource::class;
    public function getTitle(): string{
        return __('messages.list_company_members_title');
    }
    protected function getTableQuery(): Builder
    {
        return User::query()->where('company_id', auth()->user()->company_id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return true;
    }
}
