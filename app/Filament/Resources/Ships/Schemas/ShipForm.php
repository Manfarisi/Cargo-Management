<?php

namespace App\Filament\Resources\Ships\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ShipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('capacity')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['active' => 'Active', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive'])
                    ->default('active')
                    ->required(),
            ]);
    }
}
