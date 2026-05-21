<?php

namespace App\Filament\Resources\Ships;

use App\Filament\Resources\Ships\Pages;
use App\Models\Ship;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class ShipResource extends Resource
{
    protected static ?string $model = Ship::class;
    protected static ?string $navigationLabel = 'Kapal';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            TextInput::make('name')->label('Nama Kapal')->required(),
            TextInput::make('capacity')->label('Kapasitas (Ton)')->numeric()->required(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'active'      => 'Aktif',
                    'maintenance' => 'Maintenance',
                    'inactive'    => 'Tidak Aktif',
                ])
                ->default('active')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama Kapal')->searchable(),
            TextColumn::make('capacity')->label('Kapasitas (Ton)'),
            TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->color(fn($state) => match ($state) {
                    'active'      => 'success',
                    'maintenance' => 'warning',
                    'inactive'    => 'danger',
                    default       => 'gray',
                }),
        ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListShips::route('/'),
            'create' => Pages\CreateShip::route('/create'),
            'view'   => Pages\ViewShip::route('/{record}'),
            'edit'   => Pages\EditShip::route('/{record}/edit'),
        ];
    }
}
