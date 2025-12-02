<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. STATISTIK (Sesuai 3 Kartu di Foto)
        $stats = [
            'total_orders'     => Order::count(),
            'orders_selesai'   => Order::where('status_progress', 'completed')->where('status_payment', 'paid')->count(),
            'user_terdaftar'   => User::count(),
            'total_transaksi'  => Transaction::whereRaw('LOWER(transaksi_status) = ?', ['success'])->count(),
            'total_pemasukan'  => Transaction::whereRaw('LOWER(transaksi_status) = ?', ['success'])->sum('jumlah_transaksi'),
        ];


        // 2. TABEL DATA (Sesuai Kolom di Foto: ID, User, Total, Status, Tanggal)
        $recentOrders = Order::with('user') // Eager load relasi user
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id'     => '#ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT), // Format ID misal #ORD-0001
                    'user'   => $order->user->name ?? 'Guest', // Ambil nama dari relasi id_user
                    'total'  => 'Rp ' . number_format($order->total_price, 0, ',', '.'),
                    'status' => $order->status_progress, // pending, process, done, canceled
                    'date'   => $order->order_date ? date('d M Y', strtotime($order->order_date)) : $order->created_at->format('d M Y'),
                ];
            });

        return view('dashboard', compact('stats', 'recentOrders'));
    }
}
