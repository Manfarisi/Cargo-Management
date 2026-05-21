<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Ship;
use App\Models\Route;
use App\Models\Shipment;
use App\Models\ShipmentItem;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // CUSTOMERS
        $customers = [
            ['name' => 'PT. Maju Bersama', 'phone' => '08111234567', 'email' => 'maju@email.com', 'address' => 'Jl. Sudirman No. 10, Jakarta'],
            ['name' => 'CV. Sinar Laut', 'phone' => '08222345678', 'email' => 'sinar@email.com', 'address' => 'Jl. Pelabuhan No. 5, Surabaya'],
            ['name' => 'PT. Nusantara Cargo', 'phone' => '08333456789', 'email' => 'nusantara@email.com', 'address' => 'Jl. Raya Barat No. 20, Makassar'],
            ['name' => 'UD. Bahari Jaya', 'phone' => '08444567890', 'email' => 'bahari@email.com', 'address' => 'Jl. Nelayan No. 8, Medan'],
            ['name' => 'PT. Samudra Indah', 'phone' => '08555678901', 'email' => 'samudra@email.com', 'address' => 'Jl. Pantai No. 15, Semarang'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // SHIPS
        $ships = [
            ['name' => 'KM Rajawali I', 'capacity' => 5000, 'status' => 'active'],
            ['name' => 'KM Nusantara II', 'capacity' => 8000, 'status' => 'active'],
            ['name' => 'KM Bahari Jaya', 'capacity' => 3000, 'status' => 'active'],
            ['name' => 'KM Samudera III', 'capacity' => 10000, 'status' => 'maintenance'],
            ['name' => 'KM Laut Biru', 'capacity' => 6000, 'status' => 'active'],
        ];

        foreach ($ships as $ship) {
            Ship::create($ship);
        }

        // ROUTES
        $routes = [
            ['origin' => 'Jakarta', 'destination' => 'Surabaya', 'duration_days' => 3, 'price' => 5000000],
            ['origin' => 'Jakarta', 'destination' => 'Makassar', 'duration_days' => 5, 'price' => 8000000],
            ['origin' => 'Surabaya', 'destination' => 'Medan', 'duration_days' => 7, 'price' => 12000000],
            ['origin' => 'Jakarta', 'destination' => 'Batam', 'duration_days' => 4, 'price' => 7000000],
            ['origin' => 'Makassar', 'destination' => 'Papua', 'duration_days' => 6, 'price' => 15000000],
        ];

        foreach ($routes as $route) {
            Route::create($route);
        }

        // SHIPMENTS + ITEMS
        $shipments = [
            [
                'tracking_code' => 'TRK-AAA11111',
                'customer_id'   => 1,
                'ship_id'       => 1,
                'route_id'      => 1,
                'user_id'       => 1,
                'status'        => 'delivered',
                'departure_date'=> '2026-04-01',
                'arrival_date'  => '2026-04-04',
                'total_price'   => 6000000,
                'notes'         => 'Barang elektronik fragile',
                'items' => [
                    ['name' => 'TV LED 55"', 'weight' => 50, 'quantity' => 10, 'price' => 300000],
                    ['name' => 'Kulkas 2 Pintu', 'weight' => 80, 'quantity' => 5, 'price' => 600000],
                ],
            ],
            [
                'tracking_code' => 'TRK-BBB22222',
                'customer_id'   => 2,
                'ship_id'       => 2,
                'route_id'      => 2,
                'user_id'       => 1,
                'status'        => 'sailing',
                'departure_date'=> '2026-05-10',
                'arrival_date'  => '2026-05-15',
                'total_price'   => 9500000,
                'notes'         => 'Mesin industri berat',
                'items' => [
                    ['name' => 'Mesin Pompa', 'weight' => 500, 'quantity' => 2, 'price' => 2000000],
                    ['name' => 'Generator', 'weight' => 800, 'quantity' => 1, 'price' => 5500000],
                ],
            ],
            [
                'tracking_code' => 'TRK-CCC33333',
                'customer_id'   => 3,
                'ship_id'       => 3,
                'route_id'      => 3,
                'user_id'       => 1,
                'status'        => 'pending',
                'departure_date'=> '2026-05-20',
                'arrival_date'  => null,
                'total_price'   => 13000000,
                'notes'         => 'Bahan bangunan',
                'items' => [
                    ['name' => 'Semen', 'weight' => 1000, 'quantity' => 50, 'price' => 100000],
                    ['name' => 'Besi Beton', 'weight' => 2000, 'quantity' => 20, 'price' => 350000],
                ],
            ],
            [
                'tracking_code' => 'TRK-DDD44444',
                'customer_id'   => 4,
                'ship_id'       => 5,
                'route_id'      => 4,
                'user_id'       => 1,
                'status'        => 'loading',
                'departure_date'=> '2026-05-18',
                'arrival_date'  => '2026-05-22',
                'total_price'   => 8000000,
                'notes'         => 'Kendaraan bermotor',
                'items' => [
                    ['name' => 'Motor Honda', 'weight' => 150, 'quantity' => 10, 'price' => 500000],
                    ['name' => 'Sepeda Listrik', 'weight' => 30, 'quantity' => 5, 'price' => 300000],
                ],
            ],
            [
                'tracking_code' => 'TRK-EEE55555',
                'customer_id'   => 5,
                'ship_id'       => 1,
                'route_id'      => 5,
                'user_id'       => 1,
                'status'        => 'arrived',
                'departure_date'=> '2026-05-05',
                'arrival_date'  => '2026-05-11',
                'total_price'   => 16000000,
                'notes'         => 'Hasil pertanian',
                'items' => [
                    ['name' => 'Beras', 'weight' => 5000, 'quantity' => 100, 'price' => 80000],
                    ['name' => 'Jagung', 'weight' => 3000, 'quantity' => 80, 'price' => 50000],
                ],
            ],
        ];

        foreach ($shipments as $data) {
            $items = $data['items'];
            unset($data['items']);
            $shipment = Shipment::create($data);
            foreach ($items as $item) {
                ShipmentItem::create(array_merge($item, ['shipment_id' => $shipment->id]));
            }
        }
    }
}