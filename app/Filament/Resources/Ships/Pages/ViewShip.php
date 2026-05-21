<?php

namespace App\Filament\Resources\Ships\Pages;

use App\Filament\Resources\Ships\ShipResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewShip extends ViewRecord
{
    protected static string $resource = ShipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
