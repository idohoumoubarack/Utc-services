<?php

namespace App\Filament\Widgets;

use App\Models\Mentor;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MentorStats extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $totalMentors = Mentor::count();
        $activeMentors = Mentor::active()->count();
        $featuredMentors = Mentor::featured()->count();
        $avgExperience = Mentor::avg('years_experience') ?? 0;

        return [
            Stat::make('Total mentors', $totalMentors)
                ->description($activeMentors . ' actifs')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('primary'),

            Stat::make('Mentors en vedette', $featuredMentors)
                ->description('Affichés sur la page d\'accueil')
                ->descriptionIcon('heroicon-o-star')
                ->color('warning'),

            Stat::make('Expérience moyenne', round($avgExperience) . ' ans')
                ->description('Par mentor')
                ->descriptionIcon('heroicon-o-clock')
                ->color('info'),

            Stat::make('Catégories', Mentor::distinct('category')->count('category'))
                ->description('Domaines d\'expertise couverts')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success'),
        ];
    }
}
