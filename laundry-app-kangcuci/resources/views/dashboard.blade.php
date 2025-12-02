@extends('layouts.client')

@section('title', 'Dashboard Client')
@section('header_title', 'Dashboard')

@section('content')
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-lg p-8 mb-6 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
        <p class="text-blue-100">Kelola pesanan laundry Anda dengan mudah di KangCuci Laundry</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Card 1: Total Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Orders</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalOrders ?? 0 }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i data-lucide="shopping-bag" class="w-8 h-8 text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: In Progress -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">In Progress</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $inProgress ?? 0 }}</h3>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i data-lucide="clock" class="w-8 h-8 text-yellow-600"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Completed -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Completed</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $completed ?? 0 }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i data-lucide="check-circle" class="w-8 h-8 text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Create New Order -->
        <a href="{{ route('client.orders.create') }}" 
           class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition group">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 p-4 rounded-lg group-hover:bg-blue-200 transition">
                    <i data-lucide="plus-circle" class="w-8 h-8 text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Create New Order</h3>
                    <p class="text-gray-500 text-sm">Pesan laundry sekarang</p>
                </div>
            </div>
        </a>

        <!-- Check Status -->
        <a href="{{ route('status.index') }}" 
           class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition group">
            <div class="flex items-center gap-4">
                <div class="bg-green-100 p-4 rounded-lg group-hover:bg-green-200 transition">
                    <i data-lucide="package-check" class="w-8 h-8 text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Check Status</h3>
                    <p class="text-gray-500 text-sm">Lihat status laundry Anda</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-700">Orders Terbaru</h3>
            <a href="{{ route('client.orders.index') }}" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="p-6">
            @if(isset($recentOrders) && $recentOrders->count() > 0)
                <div class="space-y-4">
                    @foreach($recentOrders as $order)
                        @php
                            // ✅ Ambil status dari laundryStatus atau fallback ke status_progress
                            $currentStatus = $order->laundryStatus->status ?? $order->status_progress ?? 'pending';
                            
                            // ✅ Mapping status class & label
                            $statusConfig = match ($currentStatus) {
                                'pending' => [
                                    'class' => 'bg-gray-100 text-gray-700',
                                    'label' => 'Pending'
                                    
                                ],
                                'processing' => [
                                    'class' => 'bg-yellow-100 text-yellow-700',
                                    'label' => 'Diproses'
                                    
                                ],
                                'completed' => [
                                    'class' => 'bg-green-100 text-green-700',
                                    'label' => 'Selesai'
                                   
                                ],
                                'canceled' => [
                                    'class' => 'bg-red-100 text-red-700',
                                    'label' => 'Dibatalkan'
                                    
                                ],
                                default => [
                                    'class' => 'bg-gray-100 text-gray-600',
                                    'label' => ucfirst($currentStatus)
                                    
                                ],
                            };
                        @endphp
                        
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i data-lucide="package" class="w-5 h-5 text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        #ORD-{{ str_pad($order->id_order, 4, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800 mb-1">
                                    Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                                </p>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusConfig['class'] }}">
                                    {{ $statusConfig['label'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <i data-lucide="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                    <p>Belum ada order. <a href="{{ route('client.orders.create') }}" class="text-blue-600 hover:underline">Buat order pertama Anda!</a></p>
                </div>
            @endif
        </div>
    </div>
@endsection