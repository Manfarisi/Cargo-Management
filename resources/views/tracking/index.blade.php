<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Pengiriman - Pengiriman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-blue-800 text-white py-6 px-4 text-center">
        <h1 class="text-2xl font-bold">🚢 Pengiriman</h1>
        <p class="text-blue-200 text-sm mt-1">Sistem Tracking Pengiriman Barang</p>
    </div>

    <div class="max-w-2xl mx-auto mt-10 px-4">

        {{-- FORM TRACKING --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Lacak Pengiriman Anda</h2>
            <form action="{{ route('tracking.track') }}" method="POST">
                @csrf
                <div class="flex gap-2">
                    <input
                        type="text"
                        name="tracking_code"
                        placeholder="Masukkan kode tracking (contoh: TRK-XXXXXXXX)"
                        value="{{ old('tracking_code', request('tracking_code')) }}"
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    />
                    <button type="submit" class="bg-blue-700 text-white px-5 py-2 rounded-lg text-sm hover:bg-blue-800">
                        Lacak
                    </button>
                </div>
            </form>
        </div>

        {{-- HASIL TRACKING --}}
        @if(isset($shipment))
            @if($shipment)
            <div class="bg-white rounded-xl shadow p-6 mt-6">

                {{-- STATUS BADGE --}}
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">{{ $shipment->tracking_code }}</h3>
                    @php
                        $colors = [
                            'pending'   => 'bg-gray-200 text-gray-700',
                            'loading'   => 'bg-blue-100 text-blue-700',
                            'sailing'   => 'bg-yellow-100 text-yellow-700',
                            'arrived'   => 'bg-purple-100 text-purple-700',
                            'delivered' => 'bg-green-100 text-green-700',
                        ];
                        $labels = [
                            'pending'   => 'Pending',
                            'loading'   => 'Loading',
                            'sailing'   => 'Berlayar',
                            'arrived'   => 'Tiba',
                            'delivered' => 'Terkirim',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $colors[$shipment->status] ?? 'bg-gray-100' }}">
                        {{ $labels[$shipment->status] ?? $shipment->status }}
                    </span>
                </div>

                {{-- INFO PENGIRIMAN --}}
                <div class="grid grid-cols-2 gap-3 text-sm text-gray-600 border-t pt-4">
                    <div>
                        <p class="text-gray-400">Pengirim</p>
                        <p class="font-medium text-gray-800">{{ $shipment->customer->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Kapal</p>
                        <p class="font-medium text-gray-800">{{ $shipment->ship->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Rute</p>
                        <p class="font-medium text-gray-800">{{ $shipment->route->origin }} → {{ $shipment->route->destination }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Estimasi Tiba</p>
                        <p class="font-medium text-gray-800">{{ $shipment->arrival_date ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Tanggal Berangkat</p>
                        <p class="font-medium text-gray-800">{{ $shipment->departure_date }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Total Harga</p>
                        <p class="font-medium text-gray-800">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- DAFTAR BARANG --}}
                @if($shipment->items->count() > 0)
                <div class="mt-4 border-t pt-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Daftar Barang</p>
                    <table class="w-full text-sm text-gray-600">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-3 py-2">Nama</th>
                                <th class="px-3 py-2">Berat</th>
                                <th class="px-3 py-2">Jumlah</th>
                                <th class="px-3 py-2">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shipment->items as $item)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $item->name }}</td>
                                <td class="px-3 py-2">{{ $item->weight }} Kg</td>
                                <td class="px-3 py-2">{{ $item->quantity }}</td>
                                <td class="px-3 py-2">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                {{-- CATATAN --}}
                @if($shipment->notes)
                <div class="mt-4 border-t pt-4 text-sm text-gray-500">
                    <p class="font-medium text-gray-700">Catatan:</p>
                    <p>{{ $shipment->notes }}</p>
                </div>
                @endif

            </div>
            @else
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mt-6 text-sm text-center">
                ❌ Kode tracking tidak ditemukan. Pastikan kode yang dimasukkan benar.
            </div>
            @endif
        @endif

    </div>

</body>
</html>