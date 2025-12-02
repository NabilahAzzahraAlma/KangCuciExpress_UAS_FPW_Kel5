@extends('layouts.admin')

@section('title', 'Tambah Driver Baru')
@section('header_title', 'Tambah Driver Baru')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-700">Form Tambah Driver</h3>
                <a href="{{ route('admin.drivers.index') }}" class="text-gray-600 hover:text-gray-800 text-sm">
                    ← Kembali
                </a>
            </div>

            <div class="p-6">
                {{-- ✅ TAMPILKAN ERROR VALIDASI --}}
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.drivers.store') }}" method="POST">
                    @csrf

                    {{-- Nama Driver --}}
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Driver <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Budi Santoso">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               value="{{ old('phone') }}"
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
                               value="{{ old('vehicle_number') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: B 1234 XYZ">
                        @error('vehicle_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ✅ INFO: Status otomatis "Tersedia" --}}
                    <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-800">
                            ℹ️ <strong>Status driver baru otomatis "Tersedia".</strong> Status akan berubah menjadi "Sedang Bertugas" secara otomatis ketika driver ditugaskan untuk mengantar pesanan.
                        </p>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            💾 Simpan Driver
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