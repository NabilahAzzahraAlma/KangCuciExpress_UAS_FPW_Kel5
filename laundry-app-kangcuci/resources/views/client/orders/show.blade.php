@extends('layouts.client')

@section('title', 'Detail Order')
@section('header_title', 'Detail Order Client')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    {{-- Header dengan warna --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <h4 class="text-xl font-bold text-white">Detail Order #{{ str_pad($order->id_order, 4, '0', STR_PAD_LEFT) }}</h4>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-medium text-gray-600">User:</label>
                <p class="text-gray-800">{{ $order->user->name }}</p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-600">Total:</label>
                <p class="text-gray-800 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-600">Status Pembayaran:</label>
                <p class="text-gray-800">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                        {{ $order->status_payment == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $order->status_payment == 'paid' ? 'Lunas' : 'Belum Lunas' }}
                    </span>
                </p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-600">Status Proses:</label>
                <p class="text-gray-800">
                    @php
                        $status = $order->laundryStatus->status ?? $order->status_progress ?? 'pending';
                        $statusLabels = [
                            'pending' => 'Pending',
                            'received' => 'Diterima',
                            'process' => 'Proses',
                            'washing' => 'Dicuci',
                            'delivering' => 'Diantar',
                            'completed' => 'Selesai',
                            'canceled' => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>
                </p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-600">Tanggal Order:</label>
                <p class="text-gray-800">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-600">Metode Pembayaran:</label>
                <p class="text-gray-800 uppercase">{{ $order->method_payment }}</p>
            </div>
        </div>

        <hr class="my-4">

        {{-- Tabel Detail Item --}}
        <h5 class="text-lg font-semibold text-gray-800 mb-3">Detail Item</h5>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-700">Layanan</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-700">Jumlah (Kg/PCS)</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-3 text-sm text-gray-700">
                                {{ $detail->service->category }}
                                @if (!empty($detail->service->parfume_name))
                                    - {{ $detail->service->parfume_name }}
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-sm text-gray-700">{{ $detail->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-3 text-sm text-gray-700">
                                Rp {{ number_format($detail->sub_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Info Driver (jika ada) --}}
        @if($order->laundryStatus && $order->laundryStatus->driver)
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h5 class="text-md font-semibold text-gray-800 mb-3">Informasi Driver</h5>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <div>
                    <label class="text-gray-600 font-medium">Nama Driver:</label>
                    <p class="text-gray-800">{{ $order->laundryStatus->driver->name }}</p>
                </div>
                <div>
                    <label class="text-gray-600 font-medium">No. Telepon:</label>
                    <p class="text-gray-800">{{ $order->laundryStatus->driver->phone ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-gray-600 font-medium">Status:</label>
                    <p class="text-gray-800">{{ ucfirst($order->laundryStatus->driver_status ?? 'Belum Ditugaskan') }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Tombol Kembali --}}
        <div class="mt-6 flex justify-end">
            <a href="{{ route('client.orders.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-150">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection