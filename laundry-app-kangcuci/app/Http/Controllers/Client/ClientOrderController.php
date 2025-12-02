<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\OrderDetail;
use App\Models\LaundryStatus;

class ClientOrderController extends Controller
{
    /**
     * Menampilkan daftar order milik client
     */
    public function index()
    {
        $orders = Order::with(['orderDetails.service', 'laundryStatus.driver'])
            ->where('id_user', Auth::id())
            ->latest('order_date')
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    /**
     * Menampilkan form create order
     */
    public function create()
    {
        $services = Service::orderBy('category', 'asc')->get();
        return view('client.orders.create', compact('services'));
    }

    /**
     * Menyimpan order baru
     */
public function store(Request $request)
{
    $request->validate([
        'id_user'        => 'required|exists:users,id',
        'id_service'     => 'required|exists:services,id_service',
        'weight'         => 'required|numeric|min:1',
        'order_date'     => 'required|date',
        'method_payment' => 'required|string',
    ]);

    // Ambil Layanan untuk validasi dan kalkulasi
    $service = Service::findOrFail($request->id_service);
    
    // ✅ VALIDASI MINIMAL ORDER
    // Cek jika min_order ada DAN tidak kosong DAN tidak sama dengan "Tanpa minimal order"
    if (!empty($service->min_order) && $service->min_order !== '-' && $service->min_order !== 'Tanpa minimal order') {
        // Parse min_order (hapus teks seperti "KG" atau "PCS")
        $minOrderValue = (float) preg_replace('/[^0-9.]/', '', $service->min_order);
        
        if ($minOrderValue > 0 && $request->weight < $minOrderValue) {
            return back()
                ->withInput()
                ->withErrors([
                    'weight' => "Minimal order untuk layanan \"{$service->category}\" adalah {$service->min_order}. Jumlah yang Anda masukkan: {$request->weight} {$service->unit}"
                ]);
        }
    }

    // Hitung Total
    $grandTotal = $request->weight * $service->price_per_kg;

    DB::transaction(function () use ($request, $grandTotal, $service) {
        // A. Simpan ke Tabel Orders
        $order = Order::create([
            'id_user'         => $request->id_user,
            'total'          => $grandTotal,
            'method_payment'  => $request->method_payment,
            'status_progress' => 'pending',
            'status_payment'  => 'pending',
            'order_date'      => $request->order_date,
        ]);

        // B. Simpan ke Tabel Order Details
        OrderDetail::create([
            'id_order'   => $order->id_order,
            'service_id' => $service->id_service,
            'quantity'   => $request->weight,
            'sub_total'  => $grandTotal,
        ]);

        // C. Buat LaundryStatus
        LaundryStatus::create([
            'id_order'          => $order->id_order,
            'status'            => 'pending',
            'driver_status'     => null,
            'status_updated_at' => now(),
        ]);
    });

    return redirect()->route('client.orders.index')->with('success', 'Order baru berhasil dibuat!');
}

    /**
     * Menampilkan detail order
     */
    public function show($id)
    {
        $order = Order::with(['orderDetails.service', 'user', 'laundryStatus.driver'])
            ->where('id_user', Auth::id()) // Pastikan hanya order milik user yang login
            ->findOrFail($id);

        return view('client.orders.show', compact('order'));
    }

    /**
     * Menampilkan form edit order
     */
    public function edit($id)
    {
        $order = Order::where('id_user', Auth::id())
            ->with('orderDetails.service')
            ->findOrFail($id);

        // Hanya bisa edit jika status masih pending
        if ($order->status_progress !== 'pending') {
            return redirect()->route('client.orders.index')
                ->with('error', 'Order tidak dapat diubah karena sudah diproses!');
        }

        $services = Service::orderBy('category', 'asc')->get();

        return view('client.orders.edit', compact('order', 'services'));
    }

    /**
     * Update order
     */
    public function update(Request $request, $id)
    {
        $order = Order::where('id_user', Auth::id())->findOrFail($id);

        // Cek apakah order masih bisa diupdate
        if ($order->status_progress !== 'pending') {
            return redirect()->route('client.orders.index')
                ->with('error', 'Order tidak dapat diubah karena sudah diproses!');
        }

        $request->validate([
            'id_service'     => 'required|exists:services,id_service', // FIX: Hapus = di belakang
            'weight'         => 'required|numeric|min:1',
            'order_date'     => 'required|date',
            'method_payment' => 'required|string|in:qris,tf,cash',
        ]);

        $service = Service::findOrFail($request->id_service);
        $grandTotal = $request->weight * $service->price_per_kg;

        DB::transaction(function () use ($request, $order, $service, $grandTotal) {
            $order->update([
                'total'          => $grandTotal,
                'method_payment' => $request->method_payment, // FIX: Gunakan method_payment
                'order_date'     => $request->order_date,
            ]);

            // Update detail
            $detail = $order->orderDetails()->first();
            if ($detail) {
                $detail->update([
                    'service_id' => $service->id_service,
                    'quantity'   => $request->weight,
                    'sub_total'  => $grandTotal,
                ]);
            }
        });

        return redirect()->route('client.orders.index')
            ->with('success', 'Order berhasil diperbarui!');
    }

    /**
     * Hapus/batalkan order
     */
    public function destroy($id)
    {
        $order = Order::where('id_user', Auth::id())->findOrFail($id);

        // Hanya bisa hapus jika status masih pending
        if ($order->status_progress !== 'pending') {
            return redirect()->route('client.orders.index')
                ->with('error', 'Order tidak dapat dibatalkan karena sudah diproses!');
        }

        // Update status jadi canceled, tidak benar-benar dihapus
        $order->update(['status_progress' => 'canceled']);

        return redirect()->route('client.orders.index')
            ->with('success', 'Order berhasil dibatalkan!');
    }
}