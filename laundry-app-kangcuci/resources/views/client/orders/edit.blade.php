@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Edit Order #{{ $order->id_order }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('client.orders.update', $order->id_order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Tanggal Order</label>
                        <input type="date" class="form-control" name="order_date" value="{{ $order->order_date }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="serviceSelect" class="form-label">Pilih Layanan</label>
                        <select class="form-select" id="serviceSelect" name="service_id" required>
                            @foreach ($services as $service)
                                <option value="{{ $service->id_service }}"
                                    {{ $order->service_id == $service->id_service ? 'selected' : '' }}>
                                    {{ $service->category }} -
                                    Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}/{{ $service->unit ?? 'KG' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Berat (KG) / Satuan (PCS)</label>
                        <input type="number" class="form-control" name="weight"
                            value="{{ $order->orderDetails->first()->quantity ?? '' }}" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="payment_method" name="method_payment" required>
                            <option value="CASH" {{ $order->method_payment == 'CASH' ? 'selected' : '' }}>Tunai</option>
                            <option value="QRIS" {{ $order->method_payment == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            <option value="TRANSFER" {{ $order->method_payment == 'TRANSFER' ? 'selected' : '' }}>Transfer
                                Bank</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('client.orders.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
