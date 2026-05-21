<?php

namespace App\Filament\Widgets;

use App\Models\Shipment;
use App\Models\Customer;
use App\Models\Ship;
use App\Models\Route;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengiriman', Shipment::count())
                ->description('Semua data pengiriman')
                ->color('primary')
                ->icon('heroicon-o-archive-box'),

            Stat::make('Pengiriman Berlayar', Shipment::where('status', 'sailing')->count())
                ->description('Sedang dalam perjalanan')
                ->color('warning')
                ->icon('heroicon-o-paper-airplane'),

            Stat::make('Terkirim', Shipment::where('status', 'delivered')->count())
                ->description('Pengiriman selesai')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Total Pelanggan', Customer::count())
                ->description('Pelanggan terdaftar')
                ->color('info')
                ->icon('heroicon-o-users'),

            Stat::make('Kapal Aktif', Ship::where('status', 'active')->count())
                ->description('Kapal siap beroperasi')
                ->color('success')
                ->icon('heroicon-o-truck'),

            Stat::make('Total Rute', Route::count())
                ->description('Rute pelabuhan tersedia')
                ->color('gray')
                ->icon('heroicon-o-map'),
        ];
    }

}