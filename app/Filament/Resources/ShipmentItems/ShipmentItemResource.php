<?php

namespace App\Filament\Resources\ShipmentItems;

use App\Filament\Resources\ShipmentItems\Pages;
use App\Models\ShipmentItem;
use App\Models\Shipment;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class ShipmentItemResource extends Resource
{
    protected static ?string $model = ShipmentItem::class;
    protected static ?string $navigationLabel = 'Detail Barang';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';    

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Select::make('shipment_id')
                ->label('Kode Pengiriman')
                ->options(Shipment::all()->pluck('tracking_code', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('name')
                ->label('Nama Barang')
                ->required(),

            TextInput::make('weight')
                ->label('Berat (Kg)')
                ->numeric()
                ->required(),

            TextInput::make('quantity')
                ->label('Jumlah')
                ->numeric()
                ->required(),

            TextInput::make('price')
                ->label('Harga (Rp)')
                ->numeric()
                ->prefix('Rp')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('shipment.tracking_code')
                ->label('Kode Tracking')
                ->searchable(),
            TextColumn::make('name')
                ->label('Nama Barang')
                ->searchable(),
            TextColumn::make('weight')
                ->label('Berat (Kg)'),
            TextColumn::make('quantity')
                ->label('Jumlah'),
            TextColumn::make('price')
                ->label('Harga')
                ->money('IDR'),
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
            'index'  => Pages\ListShipmentItems::route('/'),
            'create' => Pages\CreateShipmentItem::route('/create'),
            'view'   => Pages\ViewShipmentItem::route('/{record}'),
            'edit'   => Pages\EditShipmentItem::route('/{record}/edit'),
        ];
    }
}