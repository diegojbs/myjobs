<?php

namespace App\Filament\Widgets;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ApplicationStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = Auth::id();

        return [
            Stat::make('Total Postulaciones', Application::where('user_id', $userId)->count())
                ->description('Todas tus postulaciones')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('En Proceso', Application::where('user_id', $userId)
                ->whereIn('status', [
                    ApplicationStatus::APPLIED,
                    ApplicationStatus::INTERVIEW,
                    ApplicationStatus::TECHNICAL_TEST,
                ])
                ->count())
                ->description('Activas actualmente')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),

            Stat::make('Ofertas', Application::where('user_id', $userId)
                ->where('status', ApplicationStatus::OFFER)
                ->count())
                ->description('Ofertas recibidas')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Este Mes', Application::where('user_id', $userId)
                ->whereMonth('application_date', now()->month)
                ->whereYear('application_date', now()->year)
                ->count())
                ->description('Postulaciones en ' . now()->format('F'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),
        ];
    }
}
