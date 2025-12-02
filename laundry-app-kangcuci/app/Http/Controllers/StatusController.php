<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    /**
     * Menampilkan status cucian milik user yang login saja
     */
    public function index()
    {
        // Ambil hanya order milik user yang sedang login
        $orders = Order::with(['laundryStatus.driver', 'orderDetails.service'])
            ->where('id_user', Auth::id())
            ->latest('order_date')
            ->get();

        // PERBAIKAN: Progress sesuai status di database Anda
        $progress = [
            'pending'    => 10,
            'received'   => 25,
            'process'    => 50,
            'washing'    => 65,
            'delivering' => 90,
            'completed'  => 100,
	        'canceled'   => 0,
        ];

        return view('status.index', compact('orders', 'progress'));
    }

    /**
     * Menampilkan detail status untuk 1 order
     */
    public function show($id)
    {
        // Pastikan user hanya bisa lihat order miliknya sendiri
        $order = Order::with(['laundryStatus.driver', 'orderDetails.service', 'user'])
            ->where('id_user', Auth::id())
            ->where('id_order', $id)
            ->firstOrFail();

        $progress = [
            'pending'    => 10,
            'received'   => 35,
            'process'    => 50,
            'washing'    => 65,
            'delivering' => 85,
            'completed'  => 100,
            'canceled'   => 0,
        ];

        return view('status.show', compact('order', 'progress'));
    }
}