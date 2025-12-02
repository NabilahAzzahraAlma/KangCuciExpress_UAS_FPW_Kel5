<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Hitung total orders user ini
        $totalOrders = Order::where('id_user', $userId)->count();

        // Hitung orders yang masih in progress
        $inProgress = Order::where('id_user', $userId)
            ->whereIn('status_progress', ['pending', 'process'])
            ->count();

        // Hitung orders yang sudah selesai
        $completed = Order::where('id_user', $userId)
            ->where('status_progress', 'done')
            ->count();

        // Ambil 5 orders terbaru
        $recentOrders = Order::where('id_user', $userId)
            ->orderBy('order_date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalOrders',
            'inProgress',
            'completed',
            'recentOrders'
        ));
    }
}