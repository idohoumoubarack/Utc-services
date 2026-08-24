<?php

namespace App\Filament\Resources\IncubationApplicationResource\Pages;

use App\Filament\Resources\IncubationApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIncubationApplications extends ListRecords
{
    protected static string $resource = IncubationApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
