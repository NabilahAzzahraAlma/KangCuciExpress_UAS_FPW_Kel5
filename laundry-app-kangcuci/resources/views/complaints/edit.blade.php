@extends('layouts.client')
@section('header_title', 'Edit Komplain')
@section('content')
    <div class="container">
        <!-- Wrapper for centering the form -->
        <div class="form-container">
            <h1 class="page-title">Edit Komplain</h1>

            {{-- ✅ Peringatan jika status sudah selesai --}}
            @if($complaint->status === 'selesai')
                <div class="alert alert-info">
                    <strong>ℹ️ Informasi:</strong> Komplain ini sudah diselesaikan dan telah menjadi testimoni publik di halaman utama. Data tidak dapat diubah lagi.
                </div>
                
                {{-- Tampilkan Data Read-Only --}}
                <div class="mb-3">
                    <label class="form-label">Judul Komplain</label>
                    <input type="text" class="form-control" value="{{ $complaint->title }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pesan / Deskripsi</label>
                    <textarea class="form-control" rows="6" disabled>{{ $complaint->message }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <input type="text" class="form-control" value="✅ Selesai" disabled style="background-color: #d4edda; color: #155724; font-weight: bold;">
                </div>

                <div class="form-buttons">
                    <a href="{{ route('complaints.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            @else
                {{-- Form Edit Normal jika belum selesai --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('complaints.update', $complaint) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Judul Komplain</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $complaint->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pesan / Deskripsi</label>
                        <textarea name="message" class="form-control" rows="6" required>{{ old('message', $complaint->message) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" value="{{ ucfirst($complaint->status) }}" disabled style="background-color: #fff3cd; color: #856404;">
                        <small class="text-muted">Status hanya bisa diubah oleh Admin</small>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('complaints.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Custom Styling for the Form -->
    <style>
        /* General Page Background */
        body {
            background-color: #f4f7f6;
            font-family: 'Arial', sans-serif;
        }

        /* Centered Form Container */
        .form-container {
            max-width: 900px;
            width: 100%;
            margin: 100px auto;
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Title Styling */
        .page-title {
            font-size: 36px;
            color: #38598e;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Form Label */
        .form-label {
            font-size: 18px;
            color: #333;
            margin-bottom: 8px;
        }

        /* Input & Textarea Styling */
        .form-control {
            width: 100%;
            padding: 18px;
            font-size: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        /* Button Styling */
        .btn-primary {
            background-color: #38598e;
            border-color: #38598e;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #2a4470;
        }

        .btn-secondary {
            background-color: #f1f1f1;
            border-color: #ddd;
            color: #333;
            padding: 15px 30px;
            font-size: 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        /* Alert Info Styling */
        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* Error Message Styling */
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-danger ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .alert-danger li {
            font-size: 16px;
        }

        /* Button Container */
        .form-buttons {
            text-align: center;
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
    </style>
@endsection