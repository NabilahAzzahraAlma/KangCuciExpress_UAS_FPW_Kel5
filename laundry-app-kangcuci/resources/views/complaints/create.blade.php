@extends('layouts.client')
@section('header_title', 'Tambah Komplain')
@section('content')
    <div class="main-content-wrapper">
        <div class="form-card-container">

            <h1 class="form-title">Tambah Komplain</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('complaints.store') }}" method="POST">
                @csrf
                <div class="form-group-mb3">
                    <label class="form-label-style">Judul Komplain</label>
                    <input type="text" name="title" class="form-control-style" value="{{ old('title') }}" required>
                </div>
                <div class="form-group-mb3">
                    <label class="form-label-style">Pesan / Deskripsi</label>
                    <textarea name="message" class="form-control-style textarea-style" rows="6" required>{{ old('message') }}</textarea>
                </div>

                <div class="form-actions-buttons">
                    <button type="submit" class="btn-submit">Kirim Komplain</button>
                    <a href="{{ route('complaints.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Mengatur ulang body dan wrapper agar latar belakang terlihat */
        body {
            background-color: #f4f7f6;
            /* Latar belakang abu-abu terang */
            font-family: Arial, sans-serif;
        }

        .main-content-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Agar form berada di tengah vertikal */
            padding: 20px;
        }

        /* 1. Kontainer Form (Card Box) */
        .form-card-container {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 650px;
            /* Lebar yang nyaman untuk form */
            margin: auto;
        }

        /* 2. Judul Form */
        .form-title {
            font-size: 28px;
            color: #1971ff;
            /* Warna biru seperti di gambar */
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        /* 3. Label dan Input */
        .form-label-style {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
            font-weight: 500;
        }

        .form-control-style {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ddd;
            /* Border terang */
            border-radius: 4px;
            margin-bottom: 20px;
            outline: none;
            /* Hilangkan outline default */
            transition: border-color 0.3s;
        }

        .form-control-style:focus {
            border-color: #1971ff;
            /* Border biru saat fokus */
        }

        .textarea-style {
            resize: vertical;
            min-height: 150px;
            /* Ketinggian textarea yang cukup besar */
        }

        /* 4. Aksi Tombol */
        .form-actions-buttons {
            text-align: center;
            margin-top: 30px;
        }

        /* Base Button Style */
        .btn-submit,
        .btn-cancel {
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        /* Button Hijau (Kirim/Simpan) */
        .btn-submit {
            background-color: #1971ff;
            /* Biru */
            border: 1px solid #1971ff;
            ;
            color: white;
        }

        .btn-submit:hover {
            background-color: #1971ff;
            /* Biru lebih gelap */
            border-color: #1971ff;
            ;
        }

        /* Button Abu-abu/Putih (Batal) */
        .btn-cancel {
            background-color: transparent;
            /* Transparan */
            border: none;
            /* Tanpa border */
            color: #6c757d;
            /* Warna teks abu-abu */
            font-weight: 500;
            line-height: 1.5;
            vertical-align: middle;
            text-align: center;
        }

        .btn-cancel:hover {
            color: #333;
            text-decoration: underline;
        }

        /* Error Message Styling */
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #192697;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
@endsection
