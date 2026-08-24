<?php

namespace App\Filament\Widgets;

use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TestimonialStats extends BaseWidget
{
    protected static ?int $sort = 5;

    protected function getStats(): array
    {
        $total = Testimonial::count();
        $verified = Testimonial::verified()->count();
        $avgRating = Testimonial::avg('rating') ?? 0;
        $fiveStars = Testimonial::where('rating', 5)->count();

        return [
            Stat::make('Total témoignages', $total)
                ->description($verified . ' vérifiés')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right')
                ->color('primary'),

            Stat::make('Note moyenne', number_format($avgRating, 1) . ' / 5')
                ->description($fiveStars . ' témoignages 5★')
                ->descriptionIcon('heroicon-o-star')
                ->color('warning'),

            Stat::make('Témoignages en vedette', Testimonial::featured()->count())
                ->description('Affichés en priorité')
                ->descriptionIcon('heroicon-o-sparkles')
                ->color('success'),

            Stat::make('Taux de vérification', $total > 0 ? round($verified / $total * 100) . '%' : '0%')
                ->description('Authenticité garantie')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('info'),
        ];
    }
}
