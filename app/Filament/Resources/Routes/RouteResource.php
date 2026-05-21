<?php

namespace App\Filament\Resources\Routes;

use App\Filament\Resources\Routes\Pages;
use App\Models\Route;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class RouteResource extends Resource
{
    protected static ?string $model = Route::class;
    protected static ?string $navigationLabel = 'Rute';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map';

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            TextInput::make('origin')->label('Pelabuhan Asal')->required(),
            TextInput::make('destination')->label('Pelabuhan Tujuan')->required(),
            TextInput::make('duration_days')->label('Estimasi Hari')->numeric()->required(),
            TextInput::make('price')->label('Harga Dasar (Rp)')->numeric()->prefix('Rp')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('origin')->label('Asal')->searchable(),
            TextColumn::make('destination')->label('Tujuan')->searchable(),
            TextColumn::make('duration_days')->label('Estimasi Hari'),
            TextColumn::make('price')->label('Harga Dasar')->money('IDR'),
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
            'index'  => Pages\ListRoutes::route('/'),
            'create' => Pages\CreateRoute::route('/create'),
            'view'   => Pages\ViewRoute::route('/{record}'),
            'edit'   => Pages\EditRoute::route('/{record}/edit'),
        ];
    }
}