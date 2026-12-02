<?php

namespace App\Filament\DeskWidgets;

use App\Models\KpiMark;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('KPIs', (string) KpiMark::query()->count())
                ->description('Kpiline records')
                ->color('primary'),
        ];
    }
}
