<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaundryStatus extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_status';
    
    protected $fillable = [
        'id_order',
        'id_driver',
        'status',
        'driver_status',
        'status_updated_at'
    ];

    protected $casts = [
        'status_updated_at' => 'datetime'
    ];

    // Relasi ke Order
    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    // Relasi ke Driver
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'id_driver', 'id_driver');
    }

    // Helper untuk label status
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending'     => 'Pending',
            // 'verified'    => 'Terverifikasi',
            'received'    => 'Diterima',
            'process'     => 'Proses',
            'washing'     => 'Dicuci',
            'delivering'  => 'Diantar',
            'canceled'    => 'Dibatalkan',
            'completed'   => 'Selesai',
            default       => 'Unknown'
        };
    }

    // Helper untuk label driver status
    public function getDriverStatusLabelAttribute()
    {
        return match($this->driver_status) {
            'delivering'  => 'Dalam Pengiriman',
            // 'done'        => 'Selesai Diantar',
            default       => '-'
        };
    }
}