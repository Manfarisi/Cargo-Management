<?php

namespace App\Exports;

use App\Models\Shipment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ShipmentExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Shipment::with(['customer', 'ship', 'route'])
            ->get()
            ->map(fn($s) => [
                'Kode Tracking'  => $s->tracking_code,
                'Pelanggan'      => $s->customer->name ?? '-',
                'Kapal'          => $s->ship->name ?? '-',
                'Asal'           => $s->route->origin ?? '-',
                'Tujuan'         => $s->route->destination ?? '-',
                'Status'         => $s->status,
                'Berangkat'      => $s->departure_date,
                'Tiba'           => $s->arrival_date ?? '-',
                'Total'          => $s->total_price,
                'Catatan'        => $s->notes ?? '-',
            ]);
    }

    public function headings(): array
    {
        return [
            'Kode Tracking',
            'Pelanggan',
            'Kapal',
            'Asal',
            'Tujuan',
            'Status',
            'Berangkat',
            'Tiba',
            'Total',
            'Catatan',
        ];
    }
}