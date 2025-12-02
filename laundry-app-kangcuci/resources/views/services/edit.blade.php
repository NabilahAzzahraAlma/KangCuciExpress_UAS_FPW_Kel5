@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('header_title', 'Edit Layanan')

@section('content')
    <style>
        /* Page Wrapper */
        .edit-service-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 150px);
            padding: 20px;
        }

        /* Form Card Container */
        .form-card-container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 700px;
        }

        /* Title */
        .form-title {
            font-size: 32px;
            color: #ffc107;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        /* Form Group */
        .form-group-mb3 {
            margin-bottom: 20px;
        }

        /* Label Style */
        .form-label-style {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
            font-weight: 600;
        }

        /* Input & Select Style */
        .form-control-style {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #f9f9f9;
        }

        .form-control-style:focus {
            border-color: #ffc107;
            box-shadow: 0 0 8px rgba(255, 193, 7, 0.3);
            background-color: white;
        }

        /* Error Alert */
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Action Buttons */
        .form-actions-buttons {
            text-align: center;
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        /* Button Styles */
        .btn-submit,
        .btn-cancel {
            padding: 12px 35px;
            font-size: 18px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-weight: 600;
            border: none;
        }

        /* Submit Button (Yellow) */
        .btn-submit {
            background-color: #ffc107;
            color: #000;
        }

        .btn-submit:hover {
            background-color: #ffb300;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
        }

        /* Cancel Button */
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
        }

        /* Input Number - Remove Arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

    <div class="edit-service-wrapper">
        <div class="form-card-container">
            <h1 class="form-title">Edit Layanan</h1>

            @if ($errors->any())
                <div class="alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group-mb3">
                    <label class="form-label-style">Category</label>
                    <input type="text" name="category" 
                           value="{{ old('category', $service->category) }}" 
                           class="form-control-style" 
                           placeholder="Contoh: Cuci Kering, Setrika" 
                           required>
                </div>

                <div class="form-group-mb3">
                    <label class="form-label-style">Parfum</label>
                    <select name="parfume_name" class="form-control-style" required>
                        @php
                            $parfumes = ['Floral', 'Fresh', 'Sport', 'Ocean Blue', 'Lainnya'];
                        @endphp

                        @foreach ($parfumes as $parfume_option)
                            <option value="{{ $parfume_option }}" 
                                {{ old('parfume_name', $service->parfume_name) == $parfume_option ? 'selected' : '' }}>
                                {{ $parfume_option }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-mb3">
                    <label class="form-label-style">Harga / Kg (Rp)</label>
                    <input type="number" name="price_per_kg" 
                           value="{{ old('price_per_kg', $service->price_per_kg) }}" 
                           class="form-control-style" 
                           placeholder="Contoh: 12000" 
                           required>
                </div>

                <div class="form-group-mb3">
                    <label class="form-label-style">Durasi Pengerjaan</label>
                    <input type="text" name="duration" 
                           value="{{ old('duration', $service->duration) }}" 
                           class="form-control-style" 
                           placeholder="Contoh: 2-3 hari" 
                           required>
                </div>

                <div class="form-group-mb3">
                    <label class="form-label-style">Minimum Order</label>
                    <input type="text" name="min_order" 
                           value="{{ old('min_order', $service->min_order) }}" 
                           class="form-control-style" 
                           placeholder="Contoh: 2 kg" 
                           required>
                </div>

                <div class="form-group-mb3">
                    <label class="form-label-style">Unit</label>
                    <select name="unit" class="form-control-style" required>
                        <option value="kg" {{ old('unit', $service->unit) == 'kg' ? 'selected' : '' }}>
                            Kilogram (kg)
                        </option>
                        <option value="pcs" {{ old('unit', $service->unit) == 'pcs' ? 'selected' : '' }}>
                            Pieces (pcs)
                        </option>
                        <option value="item" {{ old('unit', $service->unit) == 'item' ? 'selected' : '' }}>
                            Item
                        </option>
                    </select>
                </div>

                <div class="form-actions-buttons">
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="{{ route('admin.services.index') }}" class="btn-cancel">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection