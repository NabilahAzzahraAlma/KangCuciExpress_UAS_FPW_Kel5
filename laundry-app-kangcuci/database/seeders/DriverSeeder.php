<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Driver::create([
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'vehicle_number' => 'B 1234 XYZ',
            'status' => 'available',
        ]);

        Driver::create([
            'name' => 'Ahmad Pratama',
            'phone' => '081234567891',
            'vehicle_number' => 'B 5678 ABC',
            'status' => 'available',
        ]);

        Driver::create([
            'name' => 'Siti Nurhaliza',
            'phone' => '081234567892',
            'vehicle_number' => 'B 9012 DEF',
            'status' => 'available',
        ]);
    }
}