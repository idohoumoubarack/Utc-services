<?php

namespace App\Filament\Widgets;

use App\Models\Program;
use App\Models\Registration;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AcademyStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Formations actives', Program::where('is_active', true)->count())
                ->description(Program::where('is_featured', true)->count() . ' en vedette')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Inscriptions totales', Registration::count())
                ->description(Registration::whereMonth('created_at', now())->count() . ' ce mois')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info'),

            Stat::make('En attente', Registration::where('status', 'pending')->count())
                ->description('À traiter')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Acceptées', Registration::where('status', 'accepted')->count())
                ->description(Registration::where('status', 'rejected')->count() . ' refusées')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Réussites mises en avant', \App\Models\SuccessStory::featured()->count())
                ->description('Témoignages visibles sur l\'accueil')
                ->descriptionIcon('heroicon-o-trophy')
                ->color('success'),
        ];
    }
}
