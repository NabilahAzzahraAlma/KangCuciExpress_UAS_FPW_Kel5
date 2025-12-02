@extends('layouts.client')
@section('content')
    {{-- Konten status index di sini --}}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order - Status Cucian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4">
            {{-- Back Button --}}
            <div class="mb-6">
                <a href="{{ route('status.index') }}" 
                   class="inline-flex items-center text-gray-600 hover:text-gray-800 font-semibold">
                    ← Kembali ke Daftar Order
                </a>
            </div>

            @php
                $currentStatus = $order->laundryStatus->status ?? 'pending';
                $statusLabel = $order->laundryStatus->status_label ?? 'Pending';
                
                // Progress mapping
                $progressMap = [
                    'pending' => 10,
                    'verified' => 20,
                    'received' => 35,
                    'process' => 50,
                    'washing' => 65,
                    'delivering' => 85,
                    'complited' => 100,
                    'canceled' => 0,
                ];
                $progressPercent = $progressMap[$currentStatus] ?? 10;
                
                // Status colors
                $statusColors = [
                    'pending' => 'bg-gray-100 text-gray-700',
                    'verified' => 'bg-blue-100 text-blue-700',
                    'received' => 'bg-cyan-100 text-cyan-700',
                    'process' => 'bg-yellow-100 text-yellow-700',
                    'washing' => 'bg-purple-100 text-purple-700',
                    'delivering' => 'bg-indigo-100 text-indigo-700',
                    'complited' => 'bg-green-100 text-green-700',
                    'canceled' => 'bg-red-100 text-red-700',
                ];
                
                // Progress bar colors
                $progressBarColors = [
                    'pending' => 'bg-gray-400',
                    'verified' => 'bg-blue-500',
                    'received' => 'bg-cyan-500',
                    'process' => 'bg-yellow-500',
                    'washing' => 'bg-purple-500',
                    'delivering' => 'bg-indigo-500',
                    'complited' => 'bg-green-500',
                    'canceled' => 'bg-red-500',
                ];
                $progressBarColor = $progressBarColors[$currentStatus] ?? 'bg-gray-400';
            @endphp

            {{-- Main Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                    <h1 class="text-2xl font-bold mb-2">Detail Order Anda</h1>
                    <p class="text-blue-100">
                        Kode: <span class="font-mono font-semibold">ORD-{{ str_pad($order->id_order, 4, '0', STR_PAD_LEFT) }}</span>
                    </p>
                </div>

                <div class="p-6">
                    {{-- Order Info --}}
                    <div class="mb-6 grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Tanggal Order</p>
                            <p class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Status Pembayaran</p>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-bold
                                {{ $order->status_payment == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $order->status_payment == 'paid' ? '✓ Lunas' : '⏳ Belum Bayar' }}
                            </span>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-bold text-gray-800">Status Cucian</h3>
                            <span class="text-sm font-bold text-blue-600">{{ $progressPercent }}%</span>
                        </div>

                        {{-- Progress Bar Visual --}}
                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden mb-3">
                            <div class="h-full rounded-full transition-all duration-700 {{ $progressBarColor }}"
                                style="width: {{ $progressPercent }}%">
                            </div>
                        </div>

                        {{-- Current Status Badge --}}
                        <div class="text-center">
                            <span class="inline-block px-6 py-2 rounded-full text-base font-bold {{ $statusColors[$currentStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                    {{-- Timeline Status --}}
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Timeline Proses</h3>
                        <div class="space-y-3">
                            @php
                                $statuses = [
                                    'pending' => ['icon' => '⏳', 'label' => 'Pending'],
                                   //ada yg dihapus
                                    'received' => ['icon' => '📥', 'label' => 'Diterima'],
                                    'process' => ['icon' => '⚙️', 'label' => 'Proses'],
                                    'washing' => ['icon' => '🧼', 'label' => 'Dicuci'],
                                    'delivering' => ['icon' => '🚚', 'label' => 'Diantar'],
                                    'completed' => ['icon' => '✔️', 'label' => 'Selesai'],
                                    'canceled' => ['icon' => '❌', 'label' => 'Dibatalkan'],

                                ];
                            @endphp

                            @foreach($statuses as $key => $status)
                                <div class="flex items-center p-3 rounded-lg border-2 transition
                                    {{ $currentStatus == $key ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white' }}">
                                    <span class="text-2xl mr-3">{{ $status['icon'] }}</span>
                                    <span class="font-semibold {{ $currentStatus == $key ? 'text-blue-700' : 'text-gray-600' }}">
                                        {{ $status['label'] }}
                                    </span>
                                    @if($currentStatus == $key)
                                        <span class="ml-auto text-blue-600 font-bold text-sm">Saat Ini</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Info Driver (Tampil saat delivering atau complited) --}}
                    @if($order->laundryStatus && in_array($currentStatus, ['delivering', 'complited']))
                        <div class="mb-8 p-5 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-200">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span class="mr-2">🚚</span> Informasi Pengiriman
                            </h3>
                            @if($order->laundryStatus->driver)
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                                        <span class="text-gray-600">Driver:</span>
                                        <span class="font-bold text-gray-800">{{ $order->laundryStatus->driver->name }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                                        <span class="text-gray-600">Telepon:</span>
                                        <a href="tel:{{ $order->laundryStatus->driver->phone }}" 
                                           class="font-bold text-blue-600 hover:underline">
                                            {{ $order->laundryStatus->driver->phone }}
                                        </a>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                                        <span class="text-gray-600">Kendaraan:</span>
                                        <span class="font-bold text-gray-800">{{ $order->laundryStatus->driver->vehicle_number ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                                        <span class="text-gray-600">Status Driver:</span>
                                        <span class="px-3 py-1 rounded-full text-sm font-bold
                                            {{ $order->laundryStatus->driver_status == 'delivering' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                            {{ $order->laundryStatus->driver_status_label }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 italic">Driver belum ditugaskan</p>
                            @endif
                        </div>
                    @endif

                    {{-- Detail Layanan --}}
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Layanan</h3>
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-gray-600">Layanan</th>
                                        <th class="px-4 py-3 text-center text-gray-600">Berat</th>
                                        <th class="px-4 py-3 text-right text-gray-600">Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($order->orderDetails as $detail)
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-gray-800">
                                            {{ $detail->service->category ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-gray-600">
                                            {{ $detail->quantity }} Kg
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                            Rp {{ number_format($detail->sub_total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-blue-50">
                                    <tr>
                                        <th colspan="2" class="px-4 py-3 text-right font-bold text-gray-700">Total Biaya:</th>
                                        <th class="px-4 py-3 text-right text-blue-600 font-bold text-lg">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Metode Pembayaran</p>
                        <p class="text-base font-semibold text-gray-800">
                            {{ $order->method_payment ?? 'CASH' }}
                        </p>
                    </div>

                    {{-- Back Button --}}
                    <div class="mt-6">
                        <a href="{{ route('status.index') }}" 
                           class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg transition">
                            ← Kembali ke Daftar Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
@endsection