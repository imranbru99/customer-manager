<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Customers', (string) CustomerCard::query()->count())
                ->description('Customercard records')
                ->color('primary'),
        ];
    }
}
