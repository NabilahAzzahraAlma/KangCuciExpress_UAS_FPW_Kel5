@extends('layouts.app')

@section('title', 'Detail Orders')
@section('header_title', 'Detail Orders')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Order #{{ $order->id_order }}</h5>
                <span class="badge bg-light text-dark">{{ strtoupper($order->status_progress) }}</span>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Nama Pelanggan:</strong> {{ $order->user->name }}</p>
                        <p class="mb-1"><strong>Tanggal Order:</strong> {{ $order->order_date }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Total Bayar:</strong>
                            <span class="text-success fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </p>
                        <p class="mb-1"><strong>Status Pembayaran:</strong>
                            <span
                                class="badge {{ $order->status_payment == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($order->status_payment) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Detail Layanan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>Nama Item</th>
                                <th>Layanan</th>
                                <th>Berat (kg)</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderDetails as $detail)
                                <tr class="text-center">
                                    <td>{{ $detail->service->category ?? '-' }}</td>
                                    <td>{{ $detail->service->unit ?? '-' }}</td>
                                    <td>{{ $detail->quantity ?? '-' }}</td>
                                    <td>Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
