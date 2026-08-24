<?php

namespace App\Filament\Resources\ShineEventResource\Pages;

use App\Filament\Resources\ShineEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListShineEvents extends ListRecords
{
    protected static string $resource = ShineEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
