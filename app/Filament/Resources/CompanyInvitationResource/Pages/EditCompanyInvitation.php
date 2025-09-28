<?php

namespace App\Filament\Resources\CompanyInvitationResource\Pages;

use App\Filament\Resources\CompanyInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyInvitation extends EditRecord
{
    public function getTitle(): string{
        return __('messages.edit_company_invitations_title');
    }
    protected static string $resource = CompanyInvitationResource::class;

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
