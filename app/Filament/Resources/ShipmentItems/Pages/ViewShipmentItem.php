<?php

namespace App\Filament\Resources\ShipmentItems\Pages;

use App\Filament\Resources\ShipmentItems\ShipmentItemResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewShipmentItem extends ViewRecord
{
    protected static string $resource = ShipmentItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
