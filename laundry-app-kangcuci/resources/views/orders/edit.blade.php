@extends('layouts.admin')

@section('title', 'Edit Status Order')
@section('header_title', 'Update Pesanan #' . $order->id_order)

@section('content')

    <div class="max-w-3xl mx-auto">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 flex justify-between items-center">
            <div>
                <div class="text-sm text-gray-500">Customer</div>
                <div class="font-bold text-gray-800">{{ $order->user->name }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Total Tagihan</div>
                <div class="font-bold text-blue-700 text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
            <div class="p-8">
                <h2 class="text-lg font-bold text-gray-700 mb-6 pb-4 border-b">Form Update Status</h2>

                <form action="{{ route('admin.orders.update', $order->id_order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        {{-- ✅ Status Progress Cucian (FIXED) --}}
                        <div class="mb-4">
                            <label for="status_progress" class="block text-sm font-semibold text-gray-700 mb-2">
                                Status Cucian
                            </label>
                            <!-- <select name="status_progress" id="status_progress"
                                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                        required>
                                                    <option value="pending" {{ $order->status_progress == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                                    <option value="received" {{ $order->status_progress == 'received' ? 'selected' : '' }}>✅ Diterima</option>
                                                    <option value="process" {{ $order->status_progress == 'process' ? 'selected' : '' }}>⚙️ Sedang Diproses</option>
                                                    <option value="washing" {{ $order->status_progress == 'washing' ? 'selected' : '' }}>💧 Dicuci</option>
                                                    <option value="delivering" {{ $order->status_progress == 'delivering' ? 'selected' : '' }}>🚚 Diantar</option>
                                                    <option value="completed" {{ $order->status_progress == 'completed' ? 'selected' : '' }}>✔️ Selesai</option>
                                                    <option value="canceled" {{ $order->status_progress == 'canceled' ? 'selected' : '' }}>❌ Dibatalkan</option>
                                                    <option value="done" {{ $order->status_progress == 'done' ? 'selected' : '' }}>✔️ Selesai</option>
                                                </select> -->

                            @if (($order->laundryStatus->status ?? $order->status_progress) == 'completed')
                                <input type="disable" name="status_progress" value="completed">
                                <div class="px-4 py-3 rounded bg-green-50 text-green-800">
                                    ✔️ <strong>Selesai</strong>
                                </div>
                            @else
                                <select name="status_progress" id="status_progress"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                    <option value="pending"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'pending' ? 'selected' : '' }}>
                                        ⏳ Pending</option>
                                    <option value="received"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'received' ? 'selected' : '' }}>
                                        📥 Diterima</option>
                                    <option value="process"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'process' ? 'selected' : '' }}>
                                        ⚙️ Sedang Diproses</option>
                                    <option value="washing"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'washing' ? 'selected' : '' }}>
                                        🧼 Dicuci</option>
                                    <option value="delivering"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'delivering' ? 'selected' : '' }}>
                                        🚚 Diantar</option>
                                    <option value="completed"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'completed' ? 'selected' : '' }}>
                                        ✔️ Selesai</option>
                                    <option value="canceled"
                                        {{ ($order->laundryStatus->status ?? $order->status_progress) == 'canceled' ? 'selected' : '' }}>
                                        ❌ Dibatalkan</option>
                                </select>
                            @endif
                        </div>

                        {{-- ✅ Driver Selection (Muncul saat status = process) --}}
                        <div class="mb-4" id="driver-section" style="display: none;">
                            <label for="id_driver" class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Driver
                            </label>
                            <select name="id_driver" id="id_driver"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih Driver --</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id_driver }}"
                                        {{ optional($order->laundryStatus)->id_driver == $driver->id_driver ? 'selected' : '' }}>
                                        {{ $driver->name }} - {{ $driver->vehicle_number ?? 'No Vehicle' }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Driver akan ditugaskan saat status = Sedang Diproses</p>
                        </div>

                        {{-- Status Pembayaran --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                            <select name="status_payment" id="paymentStatus"
                                class="w-full rounded-lg border-gray-300 shadow-sm p-3 border focus:ring-blue-500">
                                <option value="pending" {{ $order->status_payment == 'pending' ? 'selected' : '' }}>Belum
                                    Lunas</option>
                                <option value="paid" {{ $order->status_payment == 'paid' ? 'selected' : '' }}>Lunas
                                    (Paid)</option>
                            </select>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div id="methodSection" class="{{ $order->status_payment == 'paid' ? '' : 'hidden' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                            <select name="method_payment"
                                class="w-full rounded-lg border-gray-300 shadow-sm p-3 border focus:ring-blue-500 bg-gray-50">
                                <option value="CASH" {{ $order->method_payment == 'CASH' ? 'selected' : '' }}>Tunai
                                    (CASH)</option>
                                <option value="QRIS" {{ $order->method_payment == 'QRIS' ? 'selected' : '' }}>QRIS
                                </option>
                                <option value="TRANSFER" {{ $order->method_payment == 'TRANSFER' ? 'selected' : '' }}>
                                    TRANSFER</option>
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Metode ini akan dicatat di laporan transaksi.</p>
                        </div>


                        {{-- Info Driver Saat Ini --}}
                        @if ($order->laundryStatus && $order->laundryStatus->driver)
                            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <strong>Driver saat ini:</strong>
                                    {{ $order->laundryStatus->driver->name }}
                                    ({{ $order->laundryStatus->driver_status_label ?? 'Idle' }})
                                </p>
                            </div>
                        @endif

                    </div>

                    <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-gray-50">
                        <a href="{{ route('admin.orders.index') }}"
                            class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition">Batal</a>
                        <button type="submit"
                            class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-md transition flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Script show/hide metode pembayaran
        const paymentStatus = document.getElementById('paymentStatus');
        const methodSection = document.getElementById('methodSection');

        paymentStatus.addEventListener('change', function() {
            if (this.value === 'paid') {
                methodSection.classList.remove('hidden');
            } else {
                methodSection.classList.add('hidden');
            }
        });

        // ✅ Show/hide driver section based on status (UPDATED)
        // document.getElementById('status_progress').addEventListener('change', function() {
        //     const driverSection = document.getElementById('driver-section');
        //     // Tampilkan driver section jika status = processing
        //     if (this.value === 'delivering') {
        //         driverSection.style.display = 'block';
        //     } else {
        //         driverSection.style.display = 'none';
        //     }
        // });

        // Check on page load
        // window.addEventListener('DOMContentLoaded', function() {
        //     const statusProgress = document.getElementById('status_progress').value;
        //     if (statusProgress === 'delivering') {
        //         document.getElementById('driver-section').style.display = 'block';
        //     }
        // });

        const statusProgress = document.getElementById('status_progress');
        const driverSection = document.getElementById('driver-section');

        if (statusProgress && driverSection) {
            statusProgress.addEventListener('change', function() {
                // Tampilkan driver section jika status = delivering
                if (this.value === 'delivering') {
                    driverSection.style.display = 'block';
                } else {
                    driverSection.style.display = 'none';
                }
            });

            // Check on page load
            window.addEventListener('DOMContentLoaded', function() {
                const currentStatus = statusProgress.value;
                if (currentStatus === 'delivering') {
                    driverSection.style.display = 'block';
                }
            });
        }
    </script>

@endsection
