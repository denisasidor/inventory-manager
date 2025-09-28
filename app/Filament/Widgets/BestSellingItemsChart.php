<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\StockMovement;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class BestSellingItemsChart extends ChartWidget
{
    protected static ?string $heading = null;

    public function getHeading(): string
    {
        return __('messages.top_selling_products');
    }
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '300px';



    protected function getData(): array
    {
        $companyId = Auth::user()->company_id;

        $topItems = StockMovement::whereHas('stock.item', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })
            ->where('type', 'out')
            ->selectRaw('stock_id, COUNT(*) as count')
            ->groupBy('stock_id')
            ->orderByDesc('count')
            ->with('stock.item')
            ->take(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => __('messages.sales'),
                    'data' => $topItems->pluck('count'),
                ],
            ],
            'labels' => $topItems->pluck('stock.item.name'),
        ];
    }


    protected function getType(): string
    {
        return 'bar';
    }
}
