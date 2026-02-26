<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Panel Principal';

    protected static ?string $title = 'Panel Principal';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\ApplicationStatsWidget::class,
            \Filament\Widgets\AccountWidget::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return 2;
    }
}
