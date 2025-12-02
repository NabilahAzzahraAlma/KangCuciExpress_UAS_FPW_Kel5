<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\LaundryStatus;

class SyncLaundryStatusSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua order yang belum punya laundry_status
        $orders = Order::doesntHave('laundryStatus')->get();

        foreach ($orders as $order) {
            // Buat laundry status dari status_progress yang ada di orders
            LaundryStatus::create([
                'id_order' => $order->id_order,
                'status' => $order->status_progress ?? 'pending',
                'driver_status' => null,
                'status_updated_at' => now(),
            ]);
        }

       $this->command->info(' Synced ' . $orders->count() . ' laundry statuses!');
    }
}