<?php

namespace App\Filament\Resources\CompanyInvitationResource\Pages;

use App\Filament\Resources\CompanyInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use App\Mail\CompanyInvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;

class CreateCompanyInvitation extends CreateRecord
{
    public function getTitle(): string{
        return __('messages.create_company_invitations_title');
    }
    public static function canAccessPage(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['company_id'] = auth()->user()->company_id;
        $data['token'] = Str::random(40);
        $data['expires_at'] = now()->addDays(7);

        return $data;
    }

    protected function afterCreate(): void
    {
        $invitation = $this->record;

        $url = route('register.invited', [
            'token' => $invitation->token,
            'lang' => App::getLocale(),
        ]);

        Mail::to($invitation->email)->send(new CompanyInvitationMail($invitation, $url));
    }
    protected static string $resource = CompanyInvitationResource::class;
}
