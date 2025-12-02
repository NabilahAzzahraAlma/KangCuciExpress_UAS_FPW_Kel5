<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User; // Pastikan model User ada
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Atau 'en_US' jika tidak butuh bahasa Indonesia
        $userIds = User::pluck('id')->toArray(); // Ambil semua ID user yang ada

        // Pastikan ada user di tabel users sebelum menjalankan seeder ini
        if (empty($userIds)) {
            echo "Harap jalankan UserSeeder terlebih dahulu atau pastikan ada data di tabel users.\n";
            return;
        }

        $statuses = ['pending', 'processing', 'completed', 'cancelled'];
        $paymentMethods = ['Transfer', 'Qris', 'Cash'];
        $numberOfOrders = 20; // Jumlah order yang ingin Anda buat

        for ($i = 0; $i < $numberOfOrders; $i++) {
            $orderDate = $faker->dateTimeBetween('-1 year', 'now');
            $status = $faker->randomElement($statuses);
            $methodPayment = $faker->randomElement($paymentMethods);
            $idPayment = ($status !== 'pending') ? $faker->uuid() : null; // id_payment hanya diisi jika tidak pending

            DB::table('orders')->insert([
                'id_user' => $faker->randomElement($userIds),
                'total' => $faker->numberBetween(100000, 5000000), // Nilai total antara 100 ribu sampai 5 juta
                'id_payment' => $idPayment,
                'method_payment' => $methodPayment,
                'order_date' => $orderDate->format('Y-m-d'),
                'update_order' => $faker->dateTimeBetween($orderDate, 'now'),
                'status_progress' => $status,
                'created_at' => $orderDate,
                'updated_at' => $faker->dateTimeBetween($orderDate, 'now'),
            ]);
        }
        echo "Berhasil menambahkan " . $numberOfOrders . " Order.\n";
    }
}
