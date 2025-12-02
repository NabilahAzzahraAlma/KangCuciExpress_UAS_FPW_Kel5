<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_statuses', function (Blueprint $table) {
            $table->id('id_status');
            $table->foreignId('id_order')->constrained('orders', 'id_order')->onDelete('cascade');
            $table->foreignId('id_driver')->nullable()->constrained('drivers', 'id_driver')->onDelete('set null');
            
            $table->enum('status', [
                'pending',
                'received', 
                'process',
                'washing',
                'delivering',
                'completed',
                'canceled'
                
            ])->default('pending');
            
            $table->enum('driver_status', ['delivering', 'done'])->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_statuses');
    }
};