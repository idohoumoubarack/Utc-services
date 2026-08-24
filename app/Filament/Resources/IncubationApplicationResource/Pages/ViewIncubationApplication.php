<?php

namespace App\Filament\Resources\IncubationApplicationResource\Pages;

use App\Filament\Resources\IncubationApplicationResource;
use Filament\Resources\Pages\ViewRecord;

class ViewIncubationApplication extends ViewRecord
{
    protected static string $resource = IncubationApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make()
                ->label('Modifier')
                ->icon('heroicon-o-pencil'),
        ];
    }
}
