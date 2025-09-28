<?php

namespace App\Filament\Widgets;

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;

class CompanyStats extends StatsOverviewWidget
{
    protected function getCards(): array
    {
        $companyId = Auth::user()->company_id;


        $users = User::where('company_id', $companyId)->get();


        $userList = $users->map(function ($user) {
            return "{$user->name} ({$user->role})";
        })->implode("\n");


        return [
            Card::make(__('messages.new_products_7d'), Item::where('company_id', $companyId)
                ->where('created_at', '>=', now()->subDays(7))->count()),

            Card::make(__('messages.stock_changes_7d'), StockMovement::where('company_id', $companyId)
                ->where('created_at', '>=', now()->subDays(7))->count()),
        ];

    }
}


