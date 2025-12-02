@extends('layouts.admin')

@section('title', 'Detail Driver')
@section('header_title', 'Detail Driver #' . $driver->id_driver)

@section('content')
    <div class="max-w-6xl mx-auto">
        {{-- Header Actions --}}
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('admin.drivers.index') }}" class="text-gray-600 hover:text-gray-800 text-sm flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar Driver
            </a>
            
            <div class="space-x-2">
                <a href="{{ route('admin.drivers.edit', $driver->id_driver) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">
                    ✏️ Edit Driver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Info Driver --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-700">Informasi Driver</h3>
                    </div>
                    <div class="p-6">
                        {{-- Avatar/Icon --}}
                        <div class="flex justify-center mb-4">
                            <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-4xl">🚗</span>
                            </div>
                        </div>

                        {{-- Driver Details --}}
                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="text-gray-500 block text-xs uppercase">Nama Driver</span>
                                <span class="font-bold text-gray-800 text-lg">{{ $driver->name }}</span>
                            </div>

                            <div>
                                <span class="text-gray-500 block text-xs uppercase">Nomor Telepon</span>
                                <span class="font-semibold text-gray-700">{{ $driver->phone }}</span>
                            </div>

                            <div>
                                <span class="text-gray-500 block text-xs uppercase">Nomor Kendaraan</span>
                                <span class="font-semibold text-gray-700">
                                    {{ $driver->vehicle_number ?? '-' }}
                                </span>
                            </div>

                            <div>
                                <span class="text-gray-500 block text-xs uppercase mb-1">Status</span>
                                @if($driver->status == 'available')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        ✅ Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        ⚠️ Sedang Bertugas
                                    </span>
                                @endif
                            </div>

                            <div>
                                <span class="text-gray-500 block text-xs uppercase mb-1">Kapasitas Order</span>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold 
                                        @if($driver->laundry_statuses_count >= 5)
                                            bg-red-100 text-red-700
                                        @elseif($driver->laundry_statuses_count >= 3)
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-blue-100 text-blue-700
                                        @endif
                                    ">
                                        {{ $driver->laundry_statuses_count }}/5 Order
                                    </span>
                                </div>
                            </div>

                            <div>
                                <span class="text-gray-500 block text-xs uppercase">Terdaftar Sejak</span>
                                <span class="text-gray-700">
                                    {{ $driver->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- List Order Aktif --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-700">Pesanan Aktif</h3>
                        <span class="text-sm text-gray-500">
                            {{ $driver->laundry_statuses_count }} pesanan
                        </span>
                    </div>

                    <div class="p-6">
                        @if($driver->laundry_statuses_count > 0)
                            <div class="space-y-3">
                                @foreach($driver->laundryStatuses()->where('driver_status', 'delivering')->with('order.user')->get() as $status)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <span class="text-sm font-bold text-blue-600">
                                                        Order #{{ $status->order->id_order }}
                                                    </span>
                                                    <span class="px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-700">
                                                        {{ $status->status_label }}
                                                    </span>
                                                </div>

                                                <div class="text-xs text-gray-600 space-y-1">
                                                    <div>
                                                        <strong>Customer:</strong> {{ $status->order->user->name }}
                                                    </div>
                                                    <div>
                                                        <strong>Total:</strong> Rp {{ number_format($status->order->total, 0, ',', '.') }}
                                                    </div>
                                                    <div>
                                                        <strong>Tanggal:</strong> {{ $status->order->order_date }}
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="{{ route('admin.orders.show', $status->order->id_order) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-xs font-semibold">
                                                Lihat Detail →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-sm">Driver tidak memiliki pesanan aktif saat ini.</p>
                                <p class="text-xs mt-1">Driver siap menerima pesanan baru.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Statistics Card --}}
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="text-xs text-gray-500 uppercase mb-1">Total Order</div>
                        <div class="text-2xl font-bold text-blue-600">
                            {{ $driver->laundryStatuses()->count() }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="text-xs text-gray-500 uppercase mb-1">Sedang Diantar</div>
                        <div class="text-2xl font-bold text-yellow-600">
                            {{ $driver->laundry_statuses_count }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="text-xs text-gray-500 uppercase mb-1">Selesai</div>
                        <div class="text-2xl font-bold text-green-600">
                            {{ $driver->laundryStatuses()->whereNull('driver_status')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection