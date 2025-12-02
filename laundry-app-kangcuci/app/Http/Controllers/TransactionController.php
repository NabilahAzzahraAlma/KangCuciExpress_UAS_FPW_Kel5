<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Exports\TransactionExport;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil data transaksi beserta relasi order dan user
        $transaksis = Transaction::with(['order', 'user'])
            ->latest('transaksi_date')
            ->paginate(10);

        // Hitung total pemasukan
        $totalPemasukan = Transaction::sum('jumlah_transaksi');

        return view('transactions.index', compact('transaksis', 'totalPemasukan'));
    }
    /**
     * Menampilkan formulir konfirmasi pembayaran untuk order tertentu.
     */
    public function createPaymentConfirmation(Order $order)
    {
        // Pastikan hanya order yang belum dibayar yang bisa diproses
        if ($order->status_payment === 'paid') {
            return redirect()->route('orders.index')->with('error', 'Order ini sudah lunas.');
        }

        return view('transactions.confirm_payment', compact('order'));
    }

    /**
     * Menyimpan data pembayaran baru dan memperbarui status order.
     */
    public function storePaymentConfirmation(Request $request, Order $order)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:1|max:' . $order->total,
            'method'       => 'required|string|max:50',
            'staff_id'     => 'required|exists:users,id',
        ]);

        // 2. Simpan transaksi baru sesuai struktur tabel
        Transaction::create([
            'id_order'         => $order->id_order,
            'id_user'          => $order->id_user,
            'id_service'       => $order->id_service, // bisa nullable kalau tidak ada
            'jumlah_transaksi' => $validated['amount'],
            'method_payment'   => $validated['method'],
            'transaksi_date'   => $validated['payment_date'],
            'transaksi_status' => 'success',
        ]);

        // 3. Update status order
        $order->update([
            'status_payment'  => 'paid',
            'status_progress' => 'process',
            'method_payment'  => $validated['method'],
        ]);

        // 4. Redirect
        return redirect()->route('transactions.index')
            ->with('success', 'Pembayaran Order #' . $order->id_order . ' berhasil dikonfirmasi.');
    }
    public function exportAllExcel()
    {
        $filename = 'Laporan_Transaksi_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new TransactionExport, $filename);
    }
}

// namespace App\Http\Controllers;

// use App\Models\Transaction;
// use App\Models\Order;
// use Illuminate\Http\Request;

// class TransactionController extends Controller
// {
//     public function index()
//     {
//         // Ambil data transaksi beserta relasi order dan user
//         $transaksis = Transaction::with(['order', 'user'])
//             ->latest('transaksi_date')
//             ->paginate(10);

//         // Hitung total pemasukan
//         $totalPemasukan = Transaction::sum('jumlah_transaksi');

//         return view('transactions.index', compact('transaksis', 'totalPemasukan'));
//     }

//     // Biasanya Transaksi dibuat OTOMATIS saat Order status_payment berubah jadi 'paid'.
//     // Tapi kalau mau manual create, bisa ditambahkan function create/store disini.

//     /**
//      * Menampilkan formulir konfirmasi pembayaran untuk order tertentu.
//      */
//     public function createPaymentConfirmation(Order $order)
//     {
//         // Pastikan hanya order yang belum dibayar yang bisa diproses
//         if ($order->status_bayar == 'Lunas') {
//             return redirect()->route('orders.index')->with('error', 'Order ini sudah lunas.');
//         }

//         // Tampilkan formulir, kirimkan data order
//         return view('transactions.confirm_payment', compact('order'));
//     }

//     /**
//      * Menyimpan data pembayaran baru dan memperbarui status order.
//      */
//     public function storePaymentConfirmation(Request $request, Order $order)
//     {
//         // 1. Validasi Input Pembayaran
//         $validatedData = $request->validate([
//             'payment_date' => 'required|date',
//             'amount' => 'required|numeric|min:1|max:' . $order->total, // Jumlah harus valid
//             'method' => 'required|string|max:50', // E-Wallet, Cash, Transfer, dll.
//             'staff_id' => 'required|exists:users,id', // ID Staff yang mengkonfirmasi
//         ]);

//         // 2. Simpan Transaksi Baru
//         $transaction = Transaction::create([
//             'order_ref' => $order->id_order,
//             'customer_id' => $order->id_user,
//             'transaction_date' => $validatedData['payment_date'],
//             'amount' => $validatedData['amount'],
//             'method' => $validatedData['method'],
//             'status' => 'success', // Asumsi staff mengkonfirmasi, statusnya sukses
//             'confirmed_by' => $validatedData['staff_id'],
//             // Tambahkan kolom lain yang relevan di tabel transactions
//         ]);

//         // 3. Perbarui Status Order
//         $order->update([
//             'status_bayar' => 'Lunas', // Update status bayar
//             'status_progress' => 'processing', // Atau sesuaikan status progress awal setelah bayar
//             'update_order' => now(),
//             // Simpan detail pembayaran ke tabel orders jika diperlukan (id_payment, method_payment)
//             'method_payment' => $validatedData['method'],
//         ]);

//         // 4. Redirect ke halaman Transaksi atau Order List
//         return redirect()->route('transactions.index')->with('success', 'Pembayaran Order #' . $order->id_order . ' berhasil dikonfirmasi.');
//     }
// }
