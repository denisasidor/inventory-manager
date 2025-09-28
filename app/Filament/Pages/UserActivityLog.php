<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserActivityLog extends Page
{
    public static function getNavigationGroup(): ?string
    {
        return __('messages.monitoring');
    }
    public static function getNavigationLabel(): string
    {
        return __('messages.users_activity_title');
    }
    public function getTitle(): string{
        return __('messages.users_activity_title');
    }
    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static string $view = 'filament.pages.user-activity-log';

    public $logs = [];

    public function mount()
    {
        $this->logs = DB::table('activity_logs')
            ->where('company_id', Auth::user()->company_id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
    }

}
