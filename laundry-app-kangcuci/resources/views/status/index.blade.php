@extends('layouts.client')
@section('content')
    {{-- Konten status index di sini --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Cucian Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4">
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Status Cucian Anda</h1>
                <p class="text-gray-500">Pantau status laundry Anda secara real-time</p>
            </div>

            {{-- Orders List --}}
            @if($orders->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                    <div class="text-6xl mb-4">🧺</div>
                    <p class="text-gray-500">Anda belum memiliki pesanan cucian.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($orders as $order)
                    @php
                        // ✅ Ambil status dari laundryStatus
                        $currentStatus = $order->laundryStatus->status ?? 'pending';
                        $statusLabel = $order->laundryStatus->status_label ?? 'Pending';
                        
                        // ✅ Progress percentage
                        $progressMap = [
                            'pending' => 10,
                            //<!-- 'verified' => 20, -->
                            'received' => 35,
                            'process' => 50,
                            'washing' => 65,
                            'delivering' => 85,
                            'completed' => 100,
                            'canceled' => 0,
                        ];
                        $progressPercent = $progressMap[$currentStatus] ?? 10;
                        
                        // ✅ Warna konsisten
                        $statusColors = [
                            'pending' => 'bg-gray-100 text-gray-700',
                            //<!-- 'verified' => 'bg-blue-100 text-blue-700', -->
                            'received' => 'bg-cyan-100 text-cyan-700',
                            'process' => 'bg-yellow-100 text-yellow-700',
                            'washing' => 'bg-purple-100 text-purple-700',
                            'delivering' => 'bg-indigo-100 text-indigo-700',
                            'completed' => 'bg-green-100 text-green-700',
                            'canceled' => 'bg-red-100 text-red-700',

                        ];
                        
                        $statusColor = $statusColors[$currentStatus] ?? 'bg-gray-100 text-gray-600';
                        
                        // ✅ Progress bar color
                        $progressBarColors = [
                            'pending' => 'bg-gray-400',
                            //ada yg dihapus
                            'received' => 'bg-cyan-500',
                            'process' => 'bg-yellow-500',
                            'washing' => 'bg-purple-500',
                            'delivering' => 'bg-indigo-500',
                            'completed' => 'bg-green-500',
                            'canceled' => 'bg-red-500',
                        ];
                        $progressBarColor = $progressBarColors[$currentStatus] ?? 'bg-gray-400';
                    @endphp

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                        {{-- Header Card --}}
                        <div class="border-b border-gray-100 pb-4 mb-4">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h2 class="text-lg font-bold text-gray-800">Status Pesanan</h2>
                                    <p class="text-sm text-gray-500">
                                        Kode Pesanan: <span class="font-mono font-semibold text-blue-600">ORD-{{ str_pad($order->id_order, 4, '0', STR_PAD_LEFT) }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Tanggal: {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                    {{ $order->status_payment == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $order->status_payment == 'paid' ? '✓ Lunas' : '⏳ Belum Bayar' }}
                                </span>
                            </div>
                        </div>

                        {{-- Order Details --}}
                        <div class="space-y-3 mb-6">
                            @foreach($order->orderDetails as $detail)
                            <div class="text-sm">
                                <span class="text-gray-600">Jenis Layanan:</span>
                                <span class="font-semibold text-gray-800">{{ $detail->service->category ?? 'N/A' }}</span>
                            </div>
                            @endforeach

                            <div class="text-sm">
                                <span class="text-gray-600">Jumlah:</span>
                                <span class="font-semibold text-gray-800">
                                    {{ $order->orderDetails->sum('quantity') }} Kg
                                </span>
                            </div>

                            <div class="text-sm">
                                <span class="text-gray-600">Total Biaya:</span>
                                <span class="font-bold text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Progress Section --}}
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-gray-700">Progres:</span>
                                <span class="text-sm font-bold text-blue-600">
                                    {{ $progressPercent }}% - {{ $statusLabel }}
                                </span>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 {{ $progressBarColor }}"
                                    style="width: {{ $progressPercent }}%">
                                </div>
                            </div>
                        </div>

                        {{-- Status Badge --}}
                        <div class="flex justify-center mb-4">
                            <span class="px-6 py-2 rounded-full text-sm font-bold {{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        {{-- Info Driver (Tampil saat status = delivering atau complited) --}}
                        @if(in_array($currentStatus, ['delivering', 'complited']) && $order->laundryStatus)
                            <div class="border-t border-gray-100 pt-4 mt-4">
                                <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                                    <h4 class="font-bold text-gray-700 mb-3 flex items-center">
                                        <span class="mr-2">🚚</span> Informasi Pengiriman
                                    </h4>
                                    @if($order->laundryStatus->driver)
                                        <div class="space-y-2 text-sm">
                                            <div>
                                                <span class="text-gray-600">Driver:</span>
                                                <span class="font-semibold text-gray-800 ml-2">{{ $order->laundryStatus->driver->name }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Telepon:</span>
                                                <span class="font-semibold text-gray-800 ml-2">{{ $order->laundryStatus->driver->phone }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Kendaraan:</span>
                                                <span class="font-semibold text-gray-800 ml-2">{{ $order->laundryStatus->driver->vehicle_number ?? '-' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Status Driver:</span>
                                                <span class="px-3 py-1 rounded-full text-xs font-bold ml-2
                                                    {{ $order->laundryStatus->driver_status == 'delivering' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                                    {{ $order->laundryStatus->driver_status_label }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500 italic">Driver belum ditugaskan</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Action Button --}}
                        <div class="mt-4">
                            <a href="{{ route('status.show', $order->id_order) }}" 
                               class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition">
                                Lihat Detail Lengkap →
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

            <!-- {{-- Logout Button --}}
            <div class="mt-8 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                        Logout
                    </button>
                </form>
            </div> -->
        </div>
    </div>
</body>
</html>

@endsection