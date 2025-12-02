@extends('layouts.admin')

@section('title', 'Edit Driver')
@section('header_title', 'Edit Driver')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-700">Edit Data Driver</h3>
                <a href="{{ route('admin.drivers.index') }}" class="text-gray-600 hover:text-gray-800 text-sm">
                    ← Kembali
                </a>
            </div>

            {{-- ✅ TAMPILKAN INFO ORDER AKTIF --}}
            @if($driver->laundry_statuses_count > 0)
                <div class="mx-6 mt-4 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded">
                    <strong>ℹ️ Info:</strong> Driver ini sedang menangani <strong>{{ $driver->laundry_statuses_count }}</strong> pesanan aktif.
                </div>
            @endif

            <div class="p-6">
                {{-- Tampilkan Error --}}
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.drivers.update', $driver->id_driver) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Driver --}}
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Driver <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $driver->name) }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Budi Santoso">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               value="{{ old('phone', $driver->phone) }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 081234567890">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nomor Kendaraan --}}
                    <div class="mb-4">
                        <label for="vehicle_number" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Kendaraan (Opsional)
                        </label>
                        <input type="text" 
                               name="vehicle_number" 
                               id="vehicle_number" 
                               value="{{ old('vehicle_number', $driver->vehicle_number) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: B 1234 XYZ">
                        @error('vehicle_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Driver --}}
                    <div class="mb-6">
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                @if($driver->laundry_statuses_count > 0) disabled @endif>
                            <option value="available" {{ old('status', $driver->status) == 'available' ? 'selected' : '' }}>
                                ✅ Tersedia
                            </option>
                            <option value="busy" {{ old('status', $driver->status) == 'busy' ? 'selected' : '' }}>
                                ⚠️ Sedang Bertugas
                            </option>
                        </select>
                        
                        @if($driver->laundry_statuses_count > 0)
                            <input type="hidden" name="status" value="{{ $driver->status }}">
                            <p class="text-xs text-red-500 mt-1 font-semibold">
                                ⚠️ Status tidak bisa diubah manual karena driver masih memiliki {{ $driver->laundry_statuses_count }} pesanan aktif. Status akan otomatis berubah ketika semua pesanan selesai.
                            </p>
                        @else
                            <p class="text-xs text-gray-500 mt-1">
                                💡 Status akan otomatis berubah ketika driver ditugaskan atau menyelesaikan pesanan.
                            </p>
                        @endif

                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Info Status Busy --}}
                    @if($driver->status == 'busy')
                    <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">
                            ⚠️ Driver ini sedang bertugas menangani <strong>{{ $driver->laundry_statuses_count }}</strong> pesanan. 
                            Status akan otomatis kembali ke "Tersedia" setelah semua pesanan selesai.
                        </p>
                    </div>
                    @endif

                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            💾 Simpan Perubahan
                        </button>
                        
                        <a href="{{ route('admin.drivers.index') }}" 
                           class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-3 px-4 rounded-lg transition text-center">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection