@extends('layouts.client')

@section('title', 'Riwayat Orders')
@section('header_title', 'Client Orders')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
    </head>

    <body>
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div
                class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50 rounded-t-xl">
                <h3 class="font-bold text-gray-700">Riwayat Order</h3>

                <a href="{{ route('client.orders.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg flex items-center gap-2 transition">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Order
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-3 border-b">ID Order</th>
                            <th class="px-6 py-3 border-b">Customer</th>
                            <th class="px-6 py-3 border-b">Tanggal Masuk</th>
                            <th class="px-6 py-3 border-b">Total Bayar</th>
                            <th class="px-6 py-3 border-b">Status Progress</th>
                            <th class="px-6 py-3 border-b">Status Bayar</th>
                            <th class="px-6 py-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-600 bg-white">
                        @forelse($orders as $order)
                            <tr class="hover:bg-blue-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-blue-600">
                                    #{{ str_pad($order->id_order, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-700">
                                    <div class="flex flex-col">
                                        <span>{{ $order->user->name ?? 'User Dihapus' }}</span>
                                        <span class="text-xs text-gray-400">{{ $order->user->phone ?? '-' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>

                                {{-- STATUS PROGRESS (FIXED) --}}
                                <td class="px-6 py-4">
                                    @php
                                        // Ambil status dari laundryStatus atau fallback ke status_progress
                                        $currentStatus =
                                            $order->laundryStatus->status ?? ($order->status_progress ?? 'pending');

                                        $statusClass = match ($currentStatus) {
                                            'pending' => 'bg-gray-100 text-gray-700',
                                            'processing' => 'bg-yellow-100 text-yellow-700',
                                            'completed' => 'bg-green-100 text-green-700',
                                            'canceled' => 'bg-red-100 text-red-700',
                                            'verified' => 'bg-blue-100 text-blue-700',
                                            'received', 'process' => 'bg-yellow-100 text-yellow-700',
                                            'washing' => 'bg-purple-100 text-purple-700',
                                            'delivering' => 'bg-indigo-100 text-indigo-700',
                                            'done' => 'bg-green-100 text-green-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };

                                        // Label yang user-friendly
                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'processing' => 'Sedang Diproses',
                                            'completed' => 'Selesai',
                                            'canceled' => 'Dibatalkan',
                                            'verified' => 'Terverifikasi',
                                            'received' => 'Diterima',
                                            'process' => 'Proses',
                                            'washing' => 'Dicuci',
                                            'delivering' => 'Diantar',
                                            'done' => 'Selesai',
                                        ];
                                        $statusLabel = $statusLabels[$currentStatus] ?? ucfirst($currentStatus);
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                {{-- STATUS BAYAR --}}
                                <td class="px-6 py-4">
                                    @if (!$order->is_unpaid)
                                        <span class="text-green-600 font-bold flex items-center gap-1">
                                            <i data-lucide="check-circle" class="w-3 h-3"></i>
                                            {{ $order->payment_status_label }}
                                        </span>
                                    @else
                                        <span class="text-red-500 font-bold flex items-center gap-1">
                                            <i data-lucide="clock" class="w-3 h-3"></i> {{ $order->payment_status_label }}
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Tombol Info Pembayaran --}}
                                        <a href="#" onclick="showPaymentInfo(); return false;"
                                            class="p-2 bg-blue-50 rounded hover:bg-blue-100 text-blue-600 transition"
                                            title="Info Pembayaran">
                                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                                        </a>

                                        {{-- TOMBOL LIHAT DETAIL --}}
                                        <a href="{{ route('client.orders.show', $order->id_order) }}"
                                            class="p-2 bg-gray-100 rounded hover:bg-gray-200 text-gray-600 transition"
                                            title="Detail">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>

                                        {{-- FORM HAPUS --}}
                                        <form action="{{ route('client.orders.destroy', $order->id_order) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus order ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 bg-red-50 rounded hover:bg-red-100 text-red-600 transition"
                                                title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                                    <p>Belum ada data order saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        </div>
        <div id="payment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 hidden">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">

                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="text-xl font-semibold text-gray-800">Detail Pembayaran</h3>
                    <button onclick="document.getElementById('payment-modal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <div class="mt-4" id="modal-content">
                </div>

                <div class="mt-5 pt-3 border-t flex justify-end">
                    <button onclick="document.getElementById('payment-modal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        <script>
            function showPaymentInfo() {
                const modal = document.getElementById('payment-modal');
                const content = document.getElementById('modal-content');

                content.innerHTML = `
        <div class="space-y-4">
            <!-- QRIS -->
            <div>
                <p class="mb-2 font-semibold">QRIS</p>
                <p>Silakan scan QR berikut:</p>
                <img src="{{ asset('img/qris-kangcuci.png') }}" 
                     alt="QRIS" 
                     class="w-48 mx-auto rounded border">
            </div>

            <!-- Transfer -->
            <div>
                <p class="mb-2 font-semibold">Transfer Bank</p>
                <p>Nomor Rekening:</p>
                <p class="font-bold text-xl text-blue-600">1234567890</p>
                <p class="text-sm text-gray-500">Bank BCA a.n. Kang Cuci</p>
            </div>

            <!-- Cash -->
            <div>
                <p class="mb-2 font-semibold">Tunai</p>
                <p>Pembayaran dilakukan langsung secara tunai kepada petugas.</p>
            </div>
        </div>
    `;

                modal.classList.remove('hidden');
            }
        </script>


    </body>
@endsection
