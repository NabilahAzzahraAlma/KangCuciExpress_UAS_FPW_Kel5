<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil Order yang memiliki Detail dan memiliki status 'done' atau 70% dari 'process'
        $eligibleOrders = Order::where('status_progress', 'done')
            ->orWhere('status_progress', 'process')
            ->get();

        $orderDetails = OrderDetail::all();

        if ($eligibleOrders->isEmpty() || $orderDetails->isEmpty()) {
            $this->command->warn('Tidak ada Order atau OrderDetail yang memenuhi syarat untuk transaksi (Status: Done/Process).');
            return;
        }

        DB::table('transactions')->truncate();
        $transactionsCount = 0;

        foreach ($eligibleOrders as $order) {
            // Ambil detail pertama dari Order ini
            $detail = $orderDetails->where('id_order', $order->id_order)->first();

            // Hanya buat transaksi jika Order tidak dibatalkan dan statusnya 'Success' (70% kemungkinan)
            if ($order->status_progress !== 'canceled' && $faker->boolean(70)) {

                Transaction::create([
                    'id_user' => $order->id_user,
                    'id_order' => $order->id_order,
                    // Kita asumsikan transaksi ini mencakup detail pertama dari order tersebut.
                    'id_order_detail' => $detail->id_order_detail ?? null,
                    'id_service' => $detail->service_id ?? null,
                    'jumlah_transaksi' => $order->total, // Jumlah transaksi = Total Order
                    'method_payment' => $order->method_payment,
                    'transaksi_date' => $order->created_at->addDays(1)->format('Y-m-d H:i:s'), // Tanggal transaksi setelah tanggal order
                    'transaksi_status' => 'Success',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $transactionsCount++;
            }
        }

        $this->command->info("{$transactionsCount} data Transaction dummy berhasil di-seed.");
    }
}
