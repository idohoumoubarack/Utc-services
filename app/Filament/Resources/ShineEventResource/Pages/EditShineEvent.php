<?php

namespace App\Filament\Resources\ShineEventResource\Pages;

use App\Filament\Resources\ShineEventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditShineEvent extends EditRecord
{
    protected static string $resource = ShineEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
