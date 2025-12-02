@extends('layouts.admin')

@section('title', 'Tambah Order')
@section('header_title', 'Form Order Baru')

@section('content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Buat Order Baru</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">

        <div class="container mt-5 mb-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Order Baru</h4>
                </div>
                <div class="card-body">
                    {{-- Pastikan action mengarah ke route store --}}
                    <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
                        @csrf

                        {{-- Menampilkan error validasi jika ada --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Pilih Pelanggan</label>
                            <select class="form-select @error('id_user') is-invalid @enderror" name="id_user" required>
                                <option value="" selected disabled>-- Pilih Pelanggan --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('id_user') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_user')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Order</label>
                            <input type="date" class="form-control @error('order_date') is-invalid @enderror" name="order_date"
                                value="{{ old('order_date', date('Y-m-d')) }}" required>
                            @error('order_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="serviceSelect" class="form-label">Pilih Layanan</label>

                            <select class="form-select @error('id_service') is-invalid @enderror" id="serviceSelect" name="id_service" onchange="updateDetails()"
                                required>
                                <option value="" selected disabled>-- Pilih Layanan --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id_service }}" data-price="{{ $service->price_per_kg }}"
                                        data-duration="{{ $service->duration ?? '-' }}"
                                        data-min="{{ $service->min_order ?? '-' }}"
                                        data-unit="{{ $service->unit ?? 'KG' }}"
                                        {{ old('id_service') == $service->id_service ? 'selected' : '' }}>
                                        {{ $service->category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_service')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row g-3 bg-light p-3 border rounded mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Harga Satuan</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp.</span>
                                    <input type="number" class="form-control bg-white" id="priceDisplay" placeholder="0"
                                        readonly>
                                    <span class="input-group-text" id="unitDisplay">/ -</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Durasi</label>
                                <input type="text" class="form-control bg-white" id="durationDisplay" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-muted">Minimal Order</label>
                                <input type="text" class="form-control bg-white" id="minOrderDisplay" readonly>
                            </div>
                        </div>

                        {{-- ✅ INPUT JUMLAH BERAT - SUDAH DIUPDATE --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Berat (KG) / Satuan (PCS)</label>
                            <input type="number" 
                                   class="form-control @error('weight') is-invalid @enderror" 
                                   name="weight" 
                                   id="qtyInput"
                                   placeholder="Masukkan angka..." 
                                   min="1" 
                                   step="1"
                                   oninput="preventDecimal(this); calculateTotal()"
                                   onkeypress="return isNumberKey(event)"
                                   value="{{ old('weight') }}" 
                                   required>
                            @error('weight')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">Hanya bilangan bulat (1, 2, 3, dst)</small>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method_select" class="form-label">Metode Pembayaran</label>
                            <select class="form-select @error('method_payment') is-invalid @enderror" id="payment_method_select" name="method_payment" required>
                                <option value="" selected disabled>-- Pilih Metode Pembayaran --</option>
                                <option value="qris" {{ old('method_payment') == 'qris' ? 'selected' : '' }}>QRIS
                                </option>
                                <option value="tf" {{ old('method_payment') == 'tf' ? 'selected' : '' }}>Transfer
                                    Account Bank</option>
                                <option value="cash" {{ old('method_payment') == 'cash' ? 'selected' : '' }}>Tunai
                                </option>
                            </select>
                            @error('method_payment')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div id="payment-info" class="mt-3" style="display:none;">
                            <div id="qris-info" style="display:none;">
                                <p>Silakan scan QR berikut (simulasi):</p>
                                <img src="{{ asset('img/qris-kangcuci.png') }}" alt="QRIS Static" class="img-fluid" style="max-width: 300px;">
                            </div>
                            <div id="tf-info" style="display:none;">
                                <p>Nomor Transfer: <strong>1234567890</strong></p>
                            </div>
                            <div id="cash-info" style="display:none;">
                                <p>Pembayaran dilakukan langsung secara tunai kepada petugas.</p>
                            </div>
                        </div>

                        <hr>

                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <strong>Total Estimasi:</strong>
                            <h3 class="mb-0" id="totalPrice">Rp. 0</h3>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary me-2">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Order</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- ========================================
             ✅ BAGIAN JAVASCRIPT DIMULAI DARI SINI
             ======================================== --}}
        <script>
            // ========================================
            // ✅ 1. FUNGSI UNTUK MENCEGAH INPUT DESIMAL
            // ========================================
            function preventDecimal(input) {
                // Hapus semua karakter non-digit
                input.value = input.value.replace(/[^0-9]/g, '');
                
                // Jika kosong, biarkan (akan divalidasi saat submit)
                if (input.value === '') return;
                
                // Konversi ke integer untuk memastikan tidak ada desimal
                let value = parseInt(input.value);
                
                // Jika hasilnya NaN atau kurang dari 1, set ke kosong (biarkan validasi form HTML)
                if (isNaN(value)) {
                    input.value = '';
                } else {
                    input.value = value;
                }
            }

            // ========================================
            // ✅ 2. FUNGSI UNTUK MENCEGAH KARAKTER SELAIN ANGKA
            // ========================================
            function isNumberKey(evt) {
                const charCode = (evt.which) ? evt.which : evt.keyCode;
                // Hanya izinkan angka 0-9
                if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                    return false;
                }
                return true;
            }

            // ========================================
            // ✅ 3. FUNGSI YANG SUDAH ADA SEBELUMNYA
            // ========================================
            document.addEventListener('DOMContentLoaded', function() {
                const serviceSelect = document.getElementById('serviceSelect');
                if (serviceSelect.value) {
                    updateDetails();
                }
                
                const paymentMethodSelect = document.getElementById('payment_method_select');
                showPaymentInfo(paymentMethodSelect.value);
                paymentMethodSelect.addEventListener('change', function() {
                    showPaymentInfo(this.value);
                });
            });

            function showPaymentInfo(method) {
                document.getElementById('payment-info').style.display = 'block';
                document.getElementById('qris-info').style.display = 'none';
                document.getElementById('tf-info').style.display = 'none';
                document.getElementById('cash-info').style.display = 'none';

                if (method === 'qris') {
                    document.getElementById('qris-info').style.display = 'block';
                } else if (method === 'tf') {
                    document.getElementById('tf-info').style.display = 'block';
                } else if (method === 'cash') {
                    document.getElementById('cash-info').style.display = 'block';
                }
                if (method === '') {
                    document.getElementById('payment-info').style.display = 'none';
                }
            }

            function updateDetails() {
                const select = document.getElementById('serviceSelect');
                if (select.selectedIndex <= 0) {
                    document.getElementById('priceDisplay').value = '';
                    document.getElementById('durationDisplay').value = '';
                    document.getElementById('minOrderDisplay').value = '';
                    document.getElementById('unitDisplay').innerText = "/ -";
                    calculateTotal();
                    return;
                }

                const selectedOption = select.options[select.selectedIndex];
                const price = selectedOption.getAttribute('data-price');
                const duration = selectedOption.getAttribute('data-duration');
                const minOrder = selectedOption.getAttribute('data-min');
                const unit = selectedOption.getAttribute('data-unit');

                document.getElementById('priceDisplay').value = price;
                document.getElementById('durationDisplay').value = duration;
                document.getElementById('minOrderDisplay').value = minOrder;
                document.getElementById('unitDisplay').innerText = "/ " + unit;

                calculateTotal();
            }

            function calculateTotal() {
                const price = document.getElementById('priceDisplay').value;
                const qty = document.getElementById('qtyInput').value;

                if (price && qty) {
                    const total = parseFloat(price) * parseInt(qty);
                    document.getElementById('totalPrice').innerText = "Rp. " + new Intl.NumberFormat('id-ID').format(total);
                } else {
                    document.getElementById('totalPrice').innerText = "Rp. 0";
                }
            }

            // ========================================
            // ✅ 4. VALIDASI MINIMAL ORDER SEBELUM SUBMIT
            // ========================================
            function validateMinOrder() {
                const select = document.getElementById('serviceSelect');
                if (select.selectedIndex <= 0) {
                    return true;
                }

                const selectedOption = select.options[select.selectedIndex];
                const minOrderText = selectedOption.getAttribute('data-min');
                const qtyInput = document.getElementById('qtyInput');
                
                // Hapus karakter non-digit dan konversi ke integer
                let qty = parseInt(qtyInput.value.replace(/[^0-9]/g, '')) || 0;
                
                // Update input dengan nilai yang sudah dibersihkan
                qtyInput.value = qty > 0 ? qty : '';
                
                // Validasi harus bilangan bulat minimal 1
                if (qty < 1) {
                    alert('⚠️ Jumlah minimal adalah 1');
                    qtyInput.focus();
                    return false;
                }
                
                // Jika tidak ada minimal order atau minimal order = "-" atau "Tanpa minimal order"
                if (!minOrderText || minOrderText === '-' || minOrderText.toLowerCase().includes('tanpa')) {
                    return true;
                }
                
                // Parse angka dari text (misal "5 KG" jadi 5)
                const minOrderValue = parseInt(minOrderText.replace(/[^0-9]/g, ''));
                
                if (minOrderValue > 0 && qty < minOrderValue) {
                    alert(`⚠️ Minimal order untuk layanan ini adalah ${minOrderText}\n\nJumlah yang Anda masukkan: ${qty}`);
                    qtyInput.focus();
                    return false;
                }
                
                return true;
            }

            // ========================================
            // ✅ 5. EVENT LISTENER PADA FORM SUBMIT
            // ========================================
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                if (!validateMinOrder()) {
                    e.preventDefault();
                }
            });
        </script>

    </body>

    </html>
@endsection