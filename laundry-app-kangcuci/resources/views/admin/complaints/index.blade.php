@extends('layouts.admin')

@section('title', 'Kelola Complaints')
@section('header_title', 'Kelola Complaints')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">Manajemen Complaints</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table container with flex to center it horizontally -->
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama User</th>
                        <th>Judul</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->user->name ?? '-' }}</td>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ Str::limit($complaint->message, 50) }}</td>
                            <td>
                                <span class="badge-status badge-{{ strtolower($complaint->status) }}">
                                    {{ ucfirst($complaint->status) }}
                                </span>
                            </td>
                            <td>{{ $complaint->created_at ? $complaint->created_at->format('d-m-Y H:i') : '-' }}</td>
                            <td>
                                <!-- Update Status Dropdown -->
                                <form action="{{ route('admin.complaints.updateStatus', $complaint) }}" method="POST"
                                    style="display:inline-block; margin-right: 5px;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select-custom" onchange="this.form.submit()">
                                        <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>
                                            Menunggu</option>
                                        <option value="proses" {{ $complaint->status == 'proses' ? 'selected' : '' }}>
                                            Proses</option>
                                        <option value="selesai" {{ $complaint->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai</option>
                                    </select>
                                </form>

                                <!-- Delete Button -->
                                <form action="{{ route('admin.complaints.destroy', $complaint) }}" method="POST"
                                    style="display:inline-block" onsubmit="return confirm('Yakin hapus komplain ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-message">Belum ada komplain.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Custom Styling for Table and UI -->
    <style>
        /* Page Background */
        body {
            background-color: #c1daf7;
            /* Light Blue Background - sama seperti client */
            font-family: Arial, sans-serif;
        }

        .container {
            padding: 20px;
        }

        /* Title */
        .page-title {
            color: #003b8e;
            /* Dark Blue */
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Centering elements */
        .d-flex {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .mb-4 {
            margin-bottom: 30px;
        }

        /* Table Container - Center the Table */
        .table-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        /* Table Styling */
        table {
            width: 90%;
            max-width: 1400px;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        th {
            background-color: #003b8e;
            /* Dark Blue - sama seperti client */
            color: white;
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        td {
            text-align: center;
            padding: 12px;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
        }

        /* Alternating Row Colors - sama seperti client */
        tbody tr:nth-child(odd) {
            background-color: #e2f0ff;
            /* Light Blue */
        }

        tbody tr:nth-child(even) {
            background-color: #ffffff;
            /* White */
        }

        tbody tr:hover {
            background-color: #d0e7ff;
            /* Hover effect */
        }

        /* Status Badge Styling */
        .badge-status {
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
            display: inline-block;
        }

        .badge-pending {
            background-color: #ffc107;
            /* Yellow */
            color: #000;
        }

        .badge-proses {
            background-color: #17a2b8;
            /* Blue */
            color: white;
        }

        .badge-selesai {
            background-color: #28a745;
            /* Green */
            color: white;
        }

        /* Custom Select Dropdown */
        .form-select-custom {
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 4px;
            border: 2px solid #003b8e;
            background-color: white;
            cursor: pointer;
            min-width: 120px;
            transition: all 0.3s;
        }

        .form-select-custom:hover {
            border-color: #0056b3;
            box-shadow: 0 0 5px rgba(0, 59, 142, 0.3);
        }

        .form-select-custom:focus {
            outline: none;
            border-color: #0056b3;
            box-shadow: 0 0 8px rgba(0, 59, 142, 0.5);
        }

        /* Delete Button */
        .btn-delete {
            background-color: #ef5350;
            /* Red */
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-delete:hover {
            background-color: #e53935;
            /* Darker Red */
        }

        /* Empty Message */
        .empty-message {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
            font-size: 16px;
        }

        /* Alert Success */
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            table {
                width: 95%;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
            }

            th,
            td {
                padding: 8px;
                font-size: 12px;
            }

            .form-select-custom {
                min-width: 100px;
                font-size: 12px;
            }

            .btn-delete {
                padding: 6px 12px;
                font-size: 12px;
            }
        }
    </style>
@endsection