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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');

            // Foreign Key ke tabel users:
            // Helper foreignId() secara otomatis membuat kolom unsignedBigInteger('id_user')
            // dan mengatur constraint ke tabel 'users' kolom 'id'.
            $table->foreignId('id_user')->constrained('users', 'id')->onDelete('cascade');

            // Kolom lainnya
            $table->integer('total')->default(0);
            $table->string('id_payment')->nullable();
            $table->string('method_payment')->nullable();
            $table->date('order_date');
            $table->timestamp('update_order')->useCurrent();
            $table->string('status_progress')->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
