<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Menampilkan daftar semua driver
     */
    public function index()
    {
        $drivers = Driver::withCount(['laundryStatuses as active_orders_count' => function($query) {
                $query->where('driver_status', 'delivering');
            }])
            ->latest()
            ->paginate(10);
            return view('drivers.index', compact('drivers'));
    }

    /**
     * Menampilkan form tambah driver baru
     */
    public function create()
    {
        return view('drivers.create');
    }


    public function show($id)
    {
        $driver = Driver::withCount(['laundryStatuses' => function($query) {
                $query->where('driver_status', 'delivering');
            }])
            ->findOrFail($id);

        return view('drivers.show', compact('driver'));
    }


    /**
     * Menyimpan driver baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'nullable|string|max:20',
        ]);

        Driver::create([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'status'         => 'available', // Default available
        ]);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit driver
     */
    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.edit', compact('driver'));
    }

    /**
     * Update data driver
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'nullable|string|max:20',
            'status'         => 'required|in:available,busy',
        ]);

        $driver = Driver::findOrFail($id);
        $driver->update([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'status'         => $request->status,
        ]);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver berhasil diupdate!');
    }

    /**
     * Hapus driver
     */
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        
        // Cek apakah driver sedang bertugas
        if ($driver->status == 'busy') {
            return redirect()->route('drivers.index')
                ->with('error', 'Tidak bisa hapus driver yang sedang bertugas!');
        }

        $driver->delete();

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver berhasil dihapus!');
    }
}