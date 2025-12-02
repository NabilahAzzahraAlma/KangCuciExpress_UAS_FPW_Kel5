<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class OrderDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menonaktifkan Foreign Key Checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $faker = Faker::create('id_ID');

        // Ambil semua data Order dan Service
        $orders = Order::all();
        $services = Service::all();

        if ($orders->isEmpty() || $services->isEmpty()) {
            $this->command->error('Pastikan OrderSeeder dan ServiceSeeder sudah dijalankan.');
            return;
        }

        // DB::table('order_details')->truncate();

        $detailsCount = 0;

        foreach ($orders as $order) {
            // Kita buat 1 sampai 3 detail untuk setiap order (Misal: Cuci Kering + Setrika)
            $numberOfDetails = $faker->numberBetween(1, 2);
            $totalOrderPrice = 0; // Reset total harga untuk order ini

            for ($i = 0; $i < $numberOfDetails; $i++) {
                $service = $faker->randomElement($services);

                $quantity = $faker->numberBetween(2, 5); // Berat atau jumlah item
                $pricePerUnit = $service->price_per_kg; // Harga per unit dari Service
                $subTotal = $quantity * $pricePerUnit;

                OrderDetail::create([
                    'id_order' => $order->id_order,
                    'service_id' => $service->id_service,
                    'quantity' => $quantity,
                    'sub_total' => $subTotal,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);

                $totalOrderPrice += $subTotal;
                $detailsCount++;
            }

            // Update kolom 'total' di tabel orders dengan nilai sebenarnya
            $order->update(['total' => $totalOrderPrice]);
        }

        $this->command->info("{$detailsCount} data OrderDetail berhasil di-seed dan kolom 'total' di tabel orders sudah diupdate.");
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
