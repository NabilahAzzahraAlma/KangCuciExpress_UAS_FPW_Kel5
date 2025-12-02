<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $table = 'drivers';
    protected $primaryKey = 'id_driver';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'phone',
        'vehicle_number',
        'status'
    ];

    // ======= RELATIONSHIPS =======
    
    /**
     * Relasi ke LaundryStatus
     */
    public function laundryStatuses()
    {
        return $this->hasMany(LaundryStatus::class, 'id_driver', 'id_driver');
    }

    public function show($id)
    {
        $driver = Driver::withCount(['laundryStatuses as active_orders_count' => function($query) {
                $query->where('driver_status', 'delivering');
            }])
            ->with(['laundryStatuses' => function($query) {
                $query->where('driver_status', 'delivering')
                    ->with('order.user');
            }])
            ->findOrFail($id);

        return view('drivers.show', compact('driver'));
    }

    /**
     * ✅ Relasi ke order yang sedang aktif (delivering)
     */
    public function activeOrders()
    {
        return $this->hasMany(LaundryStatus::class, 'id_driver', 'id_driver')
                    ->where('driver_status', 'delivering');
    }

    // ======= ACCESSORS =======
    
    /**
     * Accessor untuk status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'available' => 'Tersedia',
            'busy' => 'Sedang Bertugas',
            default => 'Unknown',
        };
    }

    // ======= HELPER METHODS =======
    
    /**
     * Cek apakah driver sedang available
     */
    public function isAvailable()
    {
        return $this->status === 'available';
    }

    /**
     * Cek apakah driver sedang sibuk
     */
    public function isBusy()
    {
        return $this->status === 'busy';
    }

    /**
     * ✅ Hitung jumlah order yang sedang ditangani
     */
    public function getActiveOrderCount()
    {
        return $this->laundryStatuses()
                    ->where('driver_status', 'delivering')
                    ->count();
    }

    /**
     * ✅ Cek apakah driver masih bisa terima order baru
     */
    public function canAcceptOrder()
    {
        return $this->getActiveOrderCount() < 5;
    }

    /**
     * ✅ Get remaining capacity
     */
    public function getRemainingCapacity()
    {
        return 5 - $this->getActiveOrderCount();
    }


    // ini bisa saja tidak dipake
    /**
     * ✅ Scope untuk driver yang masih bisa terima order
     */
    public function scopeAvailableForOrder($query)
    {
        return $query->where('status', 'available')
                     ->withCount(['laundryStatuses' => function($q) {
                         $q->where('driver_status', 'delivering');
                     }])
                     ->having('laundry_statuses_count', '<', 5);
    }
}