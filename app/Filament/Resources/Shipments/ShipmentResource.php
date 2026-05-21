<?php

namespace App\Filament\Resources\Shipments;

use App\Filament\Resources\Shipments\Pages;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\Ship;
use App\Models\Route;
use App\Models\User;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\DeleteBulkAction;
use App\Exports\ShipmentExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;

class ShipmentResource extends Resource
{
    protected static ?string $model = Shipment::class;
    protected static ?string $navigationLabel = 'Pengiriman';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';


    public static function form(Schema $form): Schema
    {
        return $form->schema([
            TextInput::make('tracking_code')
                ->label('Kode Tracking')
                ->default('TRK-' . strtoupper(Str::random(8)))
                ->disabled()
                ->dehydrated()
                ->required(),

            // AUTO: user yang login
            Select::make('user_id')
                ->label('Staff Input')
                ->options(User::all()->pluck('name', 'id'))
                ->default(fn() => Auth::id())
                ->disabled()
                ->dehydrated()
                ->required(),

            Select::make('customer_id')
                ->label('Pelanggan')
                ->options(Customer::all()->pluck('name', 'id'))
                ->searchable()
                ->required(),

            Select::make('ship_id')
                ->label('Kapal')
                ->options(Ship::where('status', 'active')->pluck('name', 'id'))
                ->searchable()
                ->required(),

            // AUTO: arrival_date dari departure_date + duration_days rute
            Select::make('route_id')
                ->label('Rute')
                ->options(
                    Route::all()->mapWithKeys(fn($r) => [
                        $r->id => $r->origin . ' → ' . $r->destination
                    ])
                )
                ->searchable()
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $set, $get) {
                    self::updateArrivalDate($set, $get);
                }),

            Select::make('status')
                ->label('Status')
                ->options([
                    'pending'   => 'Pending',
                    'loading'   => 'Loading',
                    'sailing'   => 'Berlayar',
                    'arrived'   => 'Tiba',
                    'delivered' => 'Terkirim',
                ])
                ->default('pending')
                ->required(),

            DatePicker::make('departure_date')
                ->label('Tanggal Berangkat')
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $set, $get) {
                    self::updateArrivalDate($set, $get);
                }),

            // AUTO: otomatis terisi dari departure_date + duration rute
            DatePicker::make('arrival_date')
                ->label('Tanggal Tiba (Estimasi)')
                ->disabled()
                ->dehydrated(),

            TextInput::make('total_weight')
                ->label('Total Berat (Kg)')
                ->numeric()
                ->disabled()
                ->dehydrated()
                ->default(0),

            TextInput::make('total_price')
                ->label('Total Harga (Rp)')
                ->numeric()
                ->prefix('Rp')
                ->disabled()
                ->dehydrated()
                ->default(0),

            Textarea::make('notes')
                ->label('Catatan')
                ->nullable(),

            Repeater::make('items')
                ->label('Daftar Barang')
                ->relationship()
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Barang')
                        ->required(),
                    TextInput::make('weight')
                        ->label('Berat per unit (Kg)')
                        ->numeric()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, $set, $get) {
                            self::updateTotals($set, $get);
                        }),
                    TextInput::make('quantity')
                        ->label('Jumlah')
                        ->numeric()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, $set, $get) {
                            self::updateTotals($set, $get);
                        }),
                    TextInput::make('price')
                        ->label('Harga per unit (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, $set, $get) {
                            self::updateTotals($set, $get);
                        }),
                ])
                ->columns(2)
                ->live()
                ->afterStateUpdated(function ($state, $set, $get) {
                    self::updateTotals($set, $get);
                }),
        ]);
    }

    // Hitung total harga & total berat otomatis
    public static function updateTotals($set, $get): void
    {
        $items       = $get('items') ?? [];
        $totalPrice  = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $qty    = floatval($item['quantity'] ?? 0);
            $price  = floatval($item['price'] ?? 0);
            $weight = floatval($item['weight'] ?? 0);

            $totalPrice  += $qty * $price;
            $totalWeight += $qty * $weight;
        }

        $set('total_price', $totalPrice);
        $set('total_weight', $totalWeight);
    }

    // Hitung arrival_date otomatis dari departure_date + duration rute
    public static function updateArrivalDate($set, $get): void
    {
        $routeId       = $get('route_id');
        $departureDate = $get('departure_date');

        if ($routeId && $departureDate) {
            $route = Route::find($routeId);
            if ($route) {
                $arrival = Carbon::parse($departureDate)
                    ->addDays($route->duration_days)
                    ->format('Y-m-d');
                $set('arrival_date', $arrival);
            }
        }
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('tracking_code')->label('Kode Tracking')->searchable(),
            TextColumn::make('customer.name')->label('Pelanggan')->searchable(),
            TextColumn::make('ship.name')->label('Kapal'),
            TextColumn::make('route.origin')->label('Asal'),
            TextColumn::make('route.destination')->label('Tujuan'),
            TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->color(fn($state) => match ($state) {
                    'pending'   => 'gray',
                    'loading'   => 'info',
                    'sailing'   => 'warning',
                    'arrived'   => 'primary',
                    'delivered' => 'success',
                    default     => 'gray',
                }),
            TextColumn::make('departure_date')->label('Berangkat')->date(),
            TextColumn::make('arrival_date')->label('Tiba')->date(),
            TextColumn::make('total_price')->label('Total')->money('IDR'),
        ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending'   => 'Pending',
                        'loading'   => 'Loading',
                        'sailing'   => 'Berlayar',
                        'arrived'   => 'Tiba',
                        'delivered' => 'Terkirim',
                    ]),
                SelectFilter::make('ship_id')
                    ->label('Kapal')
                    ->relationship('ship', 'name'),
                SelectFilter::make('route_id')
                    ->label('Rute')
                    ->relationship('route', 'origin'),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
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
            'index'  => Pages\ListShipments::route('/'),
            'create' => Pages\CreateShipment::route('/create'),
            'view'   => Pages\ViewShipment::route('/{record}'),
            'edit'   => Pages\EditShipment::route('/{record}/edit'),
        ];
    }
}
