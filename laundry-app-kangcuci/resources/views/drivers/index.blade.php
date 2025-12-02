@extends('layouts.admin')

@section('title', 'Kelola Driver - Admin')
@section('header_title', 'Kelola Driver')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-700">Daftar Driver</h3>
        <a href="{{ route('admin.drivers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition">
            + Tambah Driver Baru
        </a>
    </div>

    {{-- Alert Success/Error --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">✅ {{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">❌ {{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-500 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nama Driver</th>
                        <th class="px-6 py-4">Telepon</th>
                        <th class="px-6 py-4">Nomor Kendaraan</th>
                        <th class="px-6 py-4 text-center">Order Aktif</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                    @forelse($drivers as $driver)
                        @php
                            // ✅ Ambil jumlah order aktif dengan aman
                            $activeOrders = $driver->active_orders_count ?? 0;
                            $maxOrders = 5;
                            
                            // Tentukan warna badge berdasarkan kapasitas
                            if ($activeOrders >= $maxOrders) {
                                $badgeClass = 'bg-red-100 text-red-700';
                                $badgeIcon = '🔴';
                            } elseif ($activeOrders >= 3) {
                                $badgeClass = 'bg-yellow-100 text-yellow-700';
                                $badgeIcon = '🟡';
                            } else {
                                $badgeClass = 'bg-blue-100 text-blue-700';
                                $badgeIcon = '🟢';
                            }
                        @endphp
                        
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-6 py-4 font-medium text-blue-600">
                                #{{ $driver->id_driver }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('admin.drivers.show', $driver->id_driver) }}" 
                                   class="font-semibold text-gray-700 hover:text-blue-600 transition">
                                    {{ $driver->name }}
                                </a>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $driver->phone }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $driver->vehicle_number ?? '-' }}
                            </td>

                            {{-- ✅ TAMPILKAN JUMLAH ORDER AKTIF (FIXED) --}}
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ $badgeIcon }} {{ $activeOrders }}/{{ $maxOrders }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if($driver->status == 'available')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        ✓ Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        ⚠ Sedang Bertugas
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center space-x-2">
                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('admin.drivers.show', $driver->id_driver) }}" 
                                       class="text-blue-600 hover:text-blue-800 font-medium text-xs"
                                       title="Lihat Detail">
                                        👁️ Detail
                                    </a>
                                    
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.drivers.edit', $driver->id_driver) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 font-medium text-xs"
                                       title="Edit Driver">
                                        ✏️ Edit
                                    </a>
                                    
                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.drivers.destroy', $driver->id_driver) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Yakin hapus driver {{ $driver->name }}? {{ $activeOrders > 0 ? 'Driver masih punya ' . $activeOrders . ' order aktif!' : '' }}')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 font-medium text-xs 
                                                {{ $activeOrders > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                @if($activeOrders > 0) 
                                                    disabled 
                                                    title="Driver masih punya {{ $activeOrders }} order aktif" 
                                                @endif>
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                <div class="text-6xl mb-4">🚚</div>
                                <p>Belum ada data driver.</p>
                                <a href="{{ route('admin.drivers.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                                    + Tambah Driver Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($drivers->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $drivers->links() }}
        </div>
        @endif
    </div>
@endsection