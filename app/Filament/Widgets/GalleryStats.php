<?php

namespace App\Filament\Widgets;

use App\Models\Album;
use App\Models\Media;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GalleryStats extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        return [
            Stat::make('Albums publiés', Album::published()->count())
                ->description(Album::featured()->count() . ' en vedette')
                ->descriptionIcon('heroicon-o-photo')
                ->color('primary'),

            Stat::make('Total médias', Media::count())
                ->description(Media::where('file_type', 'image')->count() . ' photos, ' .
                              Media::where('file_type', 'video')->count() . ' vidéos')
                ->descriptionIcon('heroicon-o-film')
                ->color('info'),

            Stat::make('Espace utilisé', self::formatBytes(Media::sum('file_size')))
                ->description('Stockage total')
                ->descriptionIcon('heroicon-o-circle-stack')
                ->color('warning'),

            Stat::make('Vues totales', number_format(Album::sum('views_count') + Media::sum('views_count'), 0, ',', ' '))
                ->description('Cumul albums + médias')
                ->descriptionIcon('heroicon-o-eye')
                ->color('success'),
        ];
    }

    protected static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' Go';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' Mo';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' Ko';
        }
        return $bytes . ' octets';
    }
}
