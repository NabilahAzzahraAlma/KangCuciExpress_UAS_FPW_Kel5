<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('transactions', function (Blueprint $table) {
        //     $table->id('id_transaksi');
        //     $table->unsignedBigInteger('id_order');
        //     // id_order_detail & id_service opsional di sini karena sudah ada di relasi order,
        //     // tapi saya buat sesuai catatan kertas:
        //     $table->unsignedBigInteger('id_order_detail')->nullable();
        //     $table->unsignedBigInteger('id_user');
        //     $table->unsignedBigInteger('id_service')->nullable();

        //     $table->integer('jumlah_transaksi');
        //     $table->string('method_payment');
        //     $table->dateTime('transaksi_date');
        //     $table->string('transaksi_status');
        //     $table->timestamps();

        //     // Foreign Keys
        //     $table->foreign('id_order')->references('id_order')->on('orders')->onDelete('cascade');
        //     $table->foreign('id_user')->references('id_user')->on('users');
        // });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id('id_transaksi');

            // --- Foreign Keys (Menggantikan manual column definition dan FK definition) ---

            // 1. Foreign Key ke tabel 'users' (DIKOREKSI agar merujuk ke users.id)
            $table->foreignId('id_user')->constrained('users', 'id');

            // 2. Foreign Key ke tabel 'orders' (Merujuk ke orders.id_order)
            $table->foreignId('id_order')->constrained('orders', 'id_order')->onDelete('cascade');

            // 3. Foreign Key ke tabel 'order_details' (Asumsi: Anda memiliki tabel ini)
            $table->foreignId('id_order_detail')->nullable()->constrained('order_details', 'id_order_detail');

            // 4. Foreign Key ke tabel 'services' (Asumsi: Anda memiliki tabel ini)
            $table->foreignId('id_service')->nullable()->constrained('services', 'id_service');

            // ----------------------------------------------------------------------------

            $table->integer('jumlah_transaksi');
            $table->string('method_payment');
            $table->dateTime('transaksi_date');
            $table->string('transaksi_status');

            $table->timestamps();

            // CATATAN: Definisi Foreign Keys di bagian bawah telah dihapus
            // karena sudah diurus oleh helper foreignId() di atas.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
