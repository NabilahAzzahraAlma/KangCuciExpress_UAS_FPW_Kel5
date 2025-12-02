<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Driver;
use App\Models\LaundryStatus;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua order (Halaman Index)
     */
    public function index()
    {
        $orders = Order::with(['user', 'laundryStatus.driver'])
            ->latest('order_date')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan form tambah order baru
     */
    public function create()
    {
        $users = User::where('role', 'client')->get();
        $services = Service::orderBy('category', 'asc')->get();

        return view('orders.create', compact('users', 'services'));
    }

    /**
     * Menyimpan order baru ke database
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

    return redirect()->route('admin.orders.index')->with('success', 'Order baru berhasil dibuat!');
    }

    /**
     * Menampilkan detail order
     */
    public function show(Order $order)
    {
        $order = Order::with(['orderDetails.service', 'user', 'laundryStatus.driver'])
            ->findOrFail($order->id_order);

        return view('orders.show', compact('order'));
    }

    /**
     * Menghapus order
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order berhasil dihapus');
    }

    /**
     * Menampilkan Form Edit Status
     */
    public function edit($id)
    {
        $order = Order::with(['user', 'orderDetails.service', 'laundryStatus.driver'])
            ->findOrFail($id);

        // Ambil driver yang available ATAU driver yang sedang handle order ini
        $currentDriverId = $order->laundryStatus ? $order->laundryStatus->id_driver : null;

        $drivers = Driver::where(function ($query) use ($currentDriverId) {
            $query->where('status', 'available')
                ->orWhere('id_driver', $currentDriverId);
        })
            ->withCount(['laundryStatuses' => function ($query) {
                // Hitung order yang sedang di-handle (status delivering)
                $query->where('driver_status', 'delivering');
            }])
            ->having('laundry_statuses_count', '<', 5) // Maksimal 5 order
            ->orWhere('id_driver', $currentDriverId) // Tetap tampilkan driver saat ini
            ->get();

        return view('orders.edit', compact('order', 'drivers'));
    }

    /**
     * Proses Update Status & Transaksi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status_progress' => 'required|in:pending,received,process,washing,delivering,completed,canceled',
            'status_payment'  => 'required|in:pending,paid',
            'method_payment'  => 'nullable|string',
            'id_driver'       => 'nullable|exists:drivers,id_driver',
        ]);

        $order = Order::with('laundryStatus')->findOrFail($id);
        $laundryStatus = $order->laundryStatus;

        DB::transaction(function () use ($request, $order, $laundryStatus) {
            // 1. Cek transaksi otomatis jika status payment berubah jadi 'paid'
            if ($request->status_payment == 'paid' && $order->status_payment != 'paid') {
                Transaction::create([
                    'id_order'         => $order->id_order,
                    'id_user'          => $order->id_user,
                    'jumlah_transaksi' => $order->total,
                    'method_payment'   => $request->method_payment ?? 'CASH',
                    'transaksi_date'   => now(),
                    'transaksi_status' => 'success'
                ]);
            }

            // 2. Update Status Order
            $order->update([
                'status_progress' => $request->status_progress,
                'status_payment'  => $request->status_payment,
            ]);

            // 3. LOGIC DRIVER STATUS
            $driverStatus = null;
            $driverId = $laundryStatus ? $laundryStatus->id_driver : null;
            $oldDriverId = $driverId; // Simpan driver lama untuk pengecekan

            switch ($request->status_progress) {
                case 'delivering':
                    // Status "Delivering" -> Assign driver
                    if ($request->id_driver) {
                        $newDriverId = $request->id_driver;

                        // CEK: Apakah driver sudah handle 5 order?
                        $orderCount = LaundryStatus::where('id_driver', $newDriverId)
                            ->where('driver_status', 'delivering')
                            ->count();

                        if ($orderCount >= 5 && $newDriverId != $oldDriverId) {
                            throw new \Exception('Driver sudah mencapai batas maksimal 5 pesanan!');
                        }

                        $driverId = $newDriverId;
                        $driverStatus = 'delivering';

                        // Update driver jadi busy (jika berbeda dari driver lama)
                        if ($newDriverId != $oldDriverId) {
                            if ($oldDriverId) {
                                // Cek apakah driver lama masih punya order lain
                                $oldDriverOrderCount = LaundryStatus::where('id_driver', $oldDriverId)
                                    ->where('driver_status', 'delivering')
                                    ->where('id_order', '!=', $order->id_order)
                                    ->count();

                                // Jika tidak ada order lain, kembalikan status available
                                if ($oldDriverOrderCount == 0) {
                                    Driver::where('id_driver', $oldDriverId)->update(['status' => 'available']);
                                }
                            }

                            // Set driver baru jadi busy
                            Driver::where('id_driver', $newDriverId)->update(['status' => 'busy']);
                        }
                    }
                    break;

                case 'completed':
                case 'canceled':
                    // Status "Completed" atau "Canceled" -> Driver status jadi 'done'
                    $driverStatus = null; // Set null karena sudah selesai

                    // Kembalikan driver jadi available jika tidak ada order lain
                    if ($driverId) {
                        $remainingOrders = LaundryStatus::where('id_driver', $driverId)
                            ->where('driver_status', 'delivering')
                            ->where('id_order', '!=', $order->id_order)
                            ->count();

                        // Jika tidak ada order lain yang sedang diantar, set available
                        if ($remainingOrders == 0) {
                            Driver::where('id_driver', $driverId)->update(['status' => 'available']);
                        }
                    }
                    break;

                default:
                    // Status selain "delivering", "completed", "canceled" -> driver status null
                    $driverStatus = null;

                    // Kembalikan driver jadi available jika sebelumnya delivering
                    if ($driverId && $laundryStatus && $laundryStatus->driver_status == 'delivering') {
                        $remainingOrders = LaundryStatus::where('id_driver', $driverId)
                            ->where('driver_status', 'delivering')
                            ->where('id_order', '!=', $order->id_order)
                            ->count();

                        if ($remainingOrders == 0) {
                            Driver::where('id_driver', $driverId)->update(['status' => 'available']);
                        }
                        $driverId = null; // Reset driver ID
                    }
                    break;
            }

            // 4. Update/Create LaundryStatus
            if ($laundryStatus) {
                $laundryStatus->update([
                    'status'            => $request->status_progress,
                    'id_driver'         => $driverId,
                    'driver_status'     => $driverStatus,
                    'status_updated_at' => now(),
                ]);
            } else {
                // Jika belum ada LaundryStatus, buat baru
                LaundryStatus::create([
                    'id_order'          => $order->id_order,
                    'status'            => $request->status_progress,
                    'id_driver'         => $driverId,
                    'driver_status'     => $driverStatus,
                    'status_updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Status order & driver berhasil diperbarui!');
    }
}
