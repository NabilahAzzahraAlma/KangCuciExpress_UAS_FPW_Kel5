<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'id_order';
    public $incrementing = true;
    protected $keyType = 'int';

    // Masukkan semua kolom agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'id_user',
        'total',
        'id_payment',
        'method_payment',
        'order_date',
        'status_progress',
        'status_payment',
    ];


    // Relasi untuk mengambil detail-detail dari order ini
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'id_order', 'id_order');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // Relasi ke tabel Services
    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service', 'service_id');
    }

    // Label untuk tampilan
    public function getPaymentStatusLabelAttribute()
    {
        return strtolower($this->status_payment) === 'paid' ? 'Lunas' : 'Belum';
    }

    // Boolean untuk logika Blade
    public function getIsUnpaidAttribute()
    {
        return strtolower($this->status_payment) !== 'paid';
    }

    // untk status progress
    // Relasi ke LaundryStatus (One to One)
    public function laundryStatus()
    {
        return $this->hasOne(LaundryStatus::class, 'id_order', 'id_order');
    }


    // Status label
    public function getStatusLabelAttribute()
    {
        return match ($this->status_progress) {
            'pending'     => 'Pending',
            // 'completed'   => 'Selesai',         
            // 'verified'    => 'Terverifikasi',
            'received'    => 'Diterima',
            'process'     => 'Proses',
            'washing'     => 'Dicuci',
            'delivering'  => 'Diantar',
            'completed'   => 'Selesai',
            'canceled'    => 'Dibatalkan',
            default       => 'Unknown'
        };
    }
}
