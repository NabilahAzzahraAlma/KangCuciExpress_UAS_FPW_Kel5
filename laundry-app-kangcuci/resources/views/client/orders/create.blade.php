@extends('layouts.client')

@section('title', 'Buat Order Baru')
@section('header_title', 'Form Order Client')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h4 class="text-xl font-semibold text-white mb-0">Buat Pesanan Baru</h4>
        </div>
        
        <div class="p-6">
            <form action="{{ route('client.orders.store') }}" method="POST" id="orderForm">
                @csrf
                
                {{-- ✅ HIDDEN INPUT ID_USER (INI YANG KURANG!) --}}
                <input type="hidden" name="id_user" value="{{ Auth::id() }}">

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700 font-medium">Terdapat kesalahan:</p>
                                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Tanggal Order --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Order</label>
                    <input type="date" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('order_date') border-red-500 @enderror" 
                           name="order_date"
                           value="{{ old('order_date', date('Y-m-d')) }}" 
                           required>
                    @error('order_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Layanan --}}
                <div class="mb-4">
                    <label for="serviceSelect" class="block text-sm font-medium text-gray-700 mb-2">Pilih Layanan</label>
                    <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('id_service') border-red-500 @enderror" 
                            id="serviceSelect" 
                            name="id_service" 
                            onchange="updateDetails()" 
                            required>
                        <option value="" selected disabled>-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id_service }}" 
                                    data-price="{{ $service->price_per_kg }}"
                                    data-duration="{{ $service->duration ?? '-' }}"
                                    data-min="{{ $service->min_order ?? '-' }}"
                                    data-unit="{{ $service->unit ?? 'KG' }}"
                                    {{ old('id_service') == $service->id_service ? 'selected' : '' }}>
                                {{ $service->category }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_service')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Detail Layanan --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-blue-50 p-4 rounded-lg mb-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Harga Satuan</label>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600 mr-2">Rp.</span>
                            <input type="text" 
                                   class="flex-1 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" 
                                   id="priceDisplay" 
                                   placeholder="0" 
                                   readonly>
                            <span class="text-sm text-gray-600 ml-2" id="unitDisplay">/ -</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Durasi</label>
                        <input type="text" 
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" 
                               id="durationDisplay" 
                               readonly>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Minimal Order</label>
                        <input type="text" 
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" 
                               id="minOrderDisplay" 
                               readonly>
                    </div>
                </div>

                {{-- ✅ INPUT JUMLAH BERAT --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Berat (KG) / Satuan (PCS)</label>
                    <input type="number" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('weight') border-red-500 @enderror" 
                           name="weight" 
                           id="qtyInput"
                           placeholder="Masukkan angka..." 
                           min="1" 
                           step="1"
                           oninput="handleQuantityInput(this)"
                           value="{{ old('weight') }}" 
                           required>
                    @error('weight')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Hanya bilangan bulat (1, 2, 3, dst)</p>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="mb-4">
                    <label for="payment_method_select" class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('method_payment') border-red-500 @enderror" 
                            id="payment_method_select" 
                            name="method_payment" 
                            required>
                        <option value="" selected disabled>-- Pilih Metode Pembayaran --</option>
                        <option value="qris" {{ old('method_payment') == 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="tf" {{ old('method_payment') == 'tf' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="cash" {{ old('method_payment') == 'cash' ? 'selected' : '' }}>Tunai</option>
                    </select>
                    @error('method_payment')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info Pembayaran --}}
                <div id="payment-info" class="mb-4 p-4 bg-gray-50 border border-gray-200 rounded-lg" style="display:none;">
                    <div id="qris-info" style="display:none;">
                        <p class="text-sm text-gray-700 mb-2">Silakan scan QR berikut:</p>
                        <img src="{{ asset('img/qris-kangcuci.png') }}" alt="QRIS" class="max-w-xs mx-auto">
                    </div>
                    <div id="tf-info" style="display:none;">
                        <p class="text-sm text-gray-700">
                            Nomor Rekening: <strong>1234567890</strong><br>
                            Bank: <strong>BCA a/n KangCuci Laundry</strong>
                        </p>
                    </div>
                    <div id="cash-info" style="display:none;">
                        <p class="text-sm text-gray-700">
                            Pembayaran dilakukan langsung secara tunai kepada petugas saat pengantaran.
                        </p>
                    </div>
                </div>

                {{-- Total Estimasi --}}
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-gray-700">Total Estimasi:</span>
                        <h3 class="text-2xl font-bold text-green-600" id="totalPrice">Rp. 0</h3>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('client.orders.index') }}" 
                       class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                        Kembali
                    </a>
                    <button type="submit" 
                            id="submitBtn"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Simpan Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ JAVASCRIPT YANG DIPERBAIKI --}}
<script>
console.log('✅ Script loaded');

// ========================================
// ✅ 1. HANDLER INPUT QUANTITY
// ========================================
function handleQuantityInput(input) {
    // Hapus semua karakter kecuali angka
    let value = input.value.replace(/[^0-9]/g, '');
    
    // Set nilai yang sudah dibersihkan
    input.value = value;
    
    // Hitung total
    calculateTotal();
}

// ========================================
// ✅ 2. INISIALISASI SAAT HALAMAN LOAD
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM loaded');
    
    const serviceSelect = document.getElementById('serviceSelect');
    if (serviceSelect && serviceSelect.value) {
        updateDetails();
    }
    
    const paymentMethodSelect = document.getElementById('payment_method_select');
    if (paymentMethodSelect) {
        showPaymentInfo(paymentMethodSelect.value);
        paymentMethodSelect.addEventListener('change', function() {
            showPaymentInfo(this.value);
        });
    }
});

// ========================================
// ✅ 3. TAMPILKAN INFO PEMBAYARAN
// ========================================
function showPaymentInfo(method) {
    const paymentInfo = document.getElementById('payment-info');
    const qrisInfo = document.getElementById('qris-info');
    const tfInfo = document.getElementById('tf-info');
    const cashInfo = document.getElementById('cash-info');
    
    if (!paymentInfo) return;
    
    // Reset semua
    paymentInfo.style.display = 'none';
    qrisInfo.style.display = 'none';
    tfInfo.style.display = 'none';
    cashInfo.style.display = 'none';

    // Tampilkan sesuai metode
    if (method) {
        paymentInfo.style.display = 'block';
        if (method === 'qris') {
            qrisInfo.style.display = 'block';
        } else if (method === 'tf') {
            tfInfo.style.display = 'block';
        } else if (method === 'cash') {
            cashInfo.style.display = 'block';
        }
    }
}

// ========================================
// ✅ 4. UPDATE DETAIL LAYANAN
// ========================================
function updateDetails() {
    const select = document.getElementById('serviceSelect');
    const priceDisplay = document.getElementById('priceDisplay');
    const durationDisplay = document.getElementById('durationDisplay');
    const minOrderDisplay = document.getElementById('minOrderDisplay');
    const unitDisplay = document.getElementById('unitDisplay');
    
    if (!select || !priceDisplay) return;
    
    if (!select.value || select.selectedIndex <= 0) {
        priceDisplay.value = '';
        durationDisplay.value = '';
        minOrderDisplay.value = '';
        unitDisplay.innerText = "/ -";
        calculateTotal();
        return;
    }

    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || '0';
    const duration = selectedOption.getAttribute('data-duration') || '-';
    const minOrder = selectedOption.getAttribute('data-min') || '-';
    const unit = selectedOption.getAttribute('data-unit') || 'KG';

    priceDisplay.value = new Intl.NumberFormat('id-ID').format(price);
    durationDisplay.value = duration;
    minOrderDisplay.value = minOrder;
    unitDisplay.innerText = "/ " + unit;

    calculateTotal();
}

// ========================================
// ✅ 5. HITUNG TOTAL HARGA
// ========================================
function calculateTotal() {
    const select = document.getElementById('serviceSelect');
    const qtyInput = document.getElementById('qtyInput');
    const totalPriceEl = document.getElementById('totalPrice');
    
    if (!select || !qtyInput || !totalPriceEl) return;
    
    if (!select.value || select.selectedIndex <= 0) {
        totalPriceEl.innerText = "Rp. 0";
        return;
    }
    
    const selectedOption = select.options[select.selectedIndex];
    const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
    const qty = parseInt(qtyInput.value) || 0;

    if (price > 0 && qty > 0) {
        const total = price * qty;
        totalPriceEl.innerText = "Rp. " + new Intl.NumberFormat('id-ID').format(total);
    } else {
        totalPriceEl.innerText = "Rp. 0";
    }
}

// ========================================
// ✅ 6. VALIDASI SEBELUM SUBMIT
// ========================================
document.getElementById('orderForm').addEventListener('submit', function(e) {
    console.log('🚀 Form submit attempt');
    
    const serviceSelect = document.getElementById('serviceSelect');
    const qtyInput = document.getElementById('qtyInput');
    const paymentSelect = document.getElementById('payment_method_select');
    
    // Validasi 1: Layanan harus dipilih
    if (!serviceSelect.value || serviceSelect.selectedIndex <= 0) {
        e.preventDefault();
        alert('⚠️ Silakan pilih layanan terlebih dahulu!');
        serviceSelect.focus();
        console.log('❌ Validasi gagal: Layanan belum dipilih');
        return false;
    }
    
    // Validasi 2: Quantity harus diisi dan minimal 1
    const qty = parseInt(qtyInput.value);
    if (!qtyInput.value || isNaN(qty) || qty < 1) {
        e.preventDefault();
        alert('⚠️ Jumlah minimal adalah 1!');
        qtyInput.focus();
        console.log('❌ Validasi gagal: Quantity tidak valid');
        return false;
    }
    
    // Validasi 3: Cek minimal order
    const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    const minOrderText = selectedOption.getAttribute('data-min') || '';
    
    // Jika ada minimal order dan bukan "-" atau "Tanpa minimal order"
    if (minOrderText && minOrderText !== '-' && !minOrderText.toLowerCase().includes('tanpa')) {
        const minOrderValue = parseInt(minOrderText.replace(/[^0-9]/g, ''));
        
        if (!isNaN(minOrderValue) && minOrderValue > 0 && qty < minOrderValue) {
            e.preventDefault();
            alert(`⚠️ Minimal order untuk layanan ini adalah ${minOrderText}\n\nJumlah yang Anda masukkan: ${qty}`);
            qtyInput.focus();
            console.log('❌ Validasi gagal: Kurang dari minimal order');
            return false;
        }
    }
    
    // Validasi 4: Metode pembayaran harus dipilih
    if (!paymentSelect.value) {
        e.preventDefault();
        alert('⚠️ Silakan pilih metode pembayaran!');
        paymentSelect.focus();
        console.log('❌ Validasi gagal: Metode pembayaran belum dipilih');
        return false;
    }
    
    console.log('✅ Validasi berhasil, form akan disubmit');
    console.log('Data yang akan dikirim:', {
        id_user: '{{ Auth::id() }}',
        id_service: serviceSelect.value,
        weight: qty,
        order_date: document.querySelector('[name="order_date"]').value,
        method_payment: paymentSelect.value
    });
    
    return true;
});
</script>
@endsection