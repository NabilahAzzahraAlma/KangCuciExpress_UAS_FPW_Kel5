@section('header_title', 'Detail Order Client')
<h5>Detail Item</h5>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Layanan</th>
            <th>Jumlah (Kg/PCS)</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($order->orderDetails as $d)
            <tr>
                <td>{{ $d->service->category }}
                    @if (!empty($d->service->parfume_name))
                        - {{ $d->service->parfume_name }}
                    @endif
                </td>
                <td>{{ $d->quantity }}</td>
                <td>Rp {{ number_format($d->sub_total, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
