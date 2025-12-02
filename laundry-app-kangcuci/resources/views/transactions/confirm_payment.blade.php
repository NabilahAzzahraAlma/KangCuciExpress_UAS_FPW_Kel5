{{-- resources/views/transactions/confirm_payment.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Konfirmasi Pembayaran Order #{{ $order->id_order }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white p-6 shadow-md rounded-lg">
                <p class="mb-4">
                    Pelanggan: {{ $order->user->name }}<br>
                    Total Tagihan: Rp {{ number_format($order->total) }}
                </p>

                <form action="{{ route('orders.store_payment', $order->id_order) }}" method="POST">
                    @csrf

                    {{-- Input Jumlah Bayar --}}
                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah Dibayar</label>
                        <input type="number" name="amount" id="amount" class="form-control"
                            value="{{ old('amount', $order->total) }}" required min="1"
                            max="{{ $order->total }}">
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Pilihan Metode Pembayaran -->
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="" selected disabled>-- Pilih Metode Pembayaran --</option>
                            <option value="qris">QRIS</option>
                            <option value="va">Virtual Account Bank</option>
                            <option value="cash">Tunai</option>
                        </select>
                    </div>
                    <!-- QR statis / VA number (simulasi) -->
                    <div id="payment-info" class="mt-3" style="display:none;">
                        <div id="qris-info" style="display:none;">
                            <p>Silakan scan QR berikut (simulasi):</p>
                            <img src="{{ asset('img/qris-kangcuci.png') }}" alt="QRIS Static">
                        </div>
                        <div id="va-info" style="display:none;">
                            <p>Nomor Virtual Account: <strong>1234567890</strong></p>
                        </div>
                        <div id="cash-info" style="display:none;">
                            <p>Pembayaran dilakukan langsung secara tunai kepada petugas.</p>
                        </div>
                    </div>

                    <script>
                        document.getElementById('payment_method').addEventListener('change', function() {
                            document.getElementById('payment-info').style.display = 'block';
                            document.getElementById('qris-info').style.display = 'none';
                            document.getElementById('va-info').style.display = 'none';
                            document.getElementById('cash-info').style.display = 'none';

                            if (this.value === 'qris') {
                                document.getElementById('qris-info').style.display = 'block';
                            } else if (this.value === 'va') {
                                document.getElementById('va-info').style.display = 'block';
                            } else if (this.value === 'cash') {
                                document.getElementById('cash-info').style.display = 'block';
                            }
                        });
                    </script>

                    {{-- Input Tanggal Bayar --}}
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Tanggal Pembayaran</label>
                        <input type="date" name="payment_date" id="payment_date" class="form-control"
                            value="{{ old('payment_date', now()->toDateString()) }}" required>
                        @error('payment_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Input ID Staff (Hidden) --}}
                    <input type="hidden" name="staff_id" value="{{ auth()->user()->id }}">

                    <button type="submit" class="btn btn-primary mt-3">Konfirmasi Pembayaran</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    {{-- @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const methodSelect = document.getElementById('method');
                const infoContainer = document.getElementById('payment-info');
                const infoTransfer = document.getElementById('info-transfer');
                const infoEwallet = document.getElementById('info-ewallet');
                const infoCash = document.getElementById('info-cash');

                methodSelect.addEventListener('change', function() {
                    const selected = this.value;

                    // Reset semua
                    infoContainer.classList.remove('hidden');
                    infoTransfer.classList.add('hidden');
                    infoEwallet.classList.add('hidden');
                    infoCash.classList.add('hidden');

                    if (selected === 'Transfer') {
                        infoTransfer.classList.remove('hidden');
                    } else if (selected === 'E-Wallet') {
                        infoEwallet.classList.remove('hidden');
                    } else if (selected === 'Cash') {
                        infoCash.classList.remove('hidden');
                    } else {
                        infoContainer.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush --}}

</x-app-layout>
