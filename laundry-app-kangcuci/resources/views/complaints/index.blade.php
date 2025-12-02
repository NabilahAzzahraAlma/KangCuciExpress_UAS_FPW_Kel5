@extends('layouts.client')

@section('title', 'Complaints')
@section('header_title', auth()->user()->role === 'admin' ? 'Kelola Complaints' : 'Daftar Complaints Saya')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">
                {{ auth()->user()->role === 'admin' ? 'Manajemen Complaints' : 'Complaints Client' }}
            </h1>
            <a href="{{ route('complaints.create') }}" class="btn btn-primary">
                + Tambah Complaint
            </a>
        </div>

        {{-- Success/Warning Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Table container with flex to center it horizontally -->
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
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
                            <td>{{ $complaint->title }}</td>
                            <td>{{ Str::limit($complaint->message, 50) }}</td>
                            <td>
                                @if($complaint->status === 'pending')
                                    <span class="badge-status badge-pending">Menunggu</span>
                                @elseif($complaint->status === 'proses')
                                    <span class="badge-status badge-proses">Diproses</span>
                                @elseif($complaint->status === 'selesai')
                                    <span class="badge-status badge-selesai">✅ Selesai</span>
                                @endif
                            </td>
                            <td>{{ $complaint->created_at ? $complaint->created_at->format('d-m-Y H:i') : 'Tanggal tidak tersedia' }}
                            </td>
                            <td>
                                @if (Auth::user()->role == 'client')
                                    {{-- ✅ CLIENT ACTIONS --}}
                                    
                                    {{-- Hide button Edit jika status sudah selesai --}}
                                    @if($complaint->status !== 'selesai')
                                        <a href="{{ route('complaints.edit', $complaint) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                    @else
                                        <span class="badge-testimoni">
                                            📢 Testimoni Publik
                                        </span>
                                    @endif

                                    {{-- Button Hapus dengan warning khusus --}}
                                    <form action="{{ route('complaints.destroy', $complaint) }}" method="POST"
                                        style="display:inline-block" 
                                        onsubmit="return confirm('{{ $complaint->status === 'selesai' ? '⚠️ PERHATIAN!\n\nKomplain ini sudah menjadi TESTIMONI PUBLIK di halaman utama website.\n\nJika dihapus, testimoni akan hilang dari landing page.\n\nYakin ingin menghapus?' : 'Yakin hapus komplain ini?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>

                                @elseif (Auth::user()->role == 'admin')
                                    {{-- ✅ ADMIN ACTIONS --}}

                                    {{-- Update Status Dropdown --}}
                                    <form action="{{ route('admin.complaints.updateStatus', $complaint) }}" method="POST"
                                        style="display:inline-block; margin-right: 5px;">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm status-dropdown" 
                                                onchange="confirmStatusChange(this, '{{ $complaint->status }}')">
                                            <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>
                                                Menunggu</option>
                                            <option value="proses" {{ $complaint->status == 'proses' ? 'selected' : '' }}>
                                                Proses</option>
                                            <option value="selesai" {{ $complaint->status == 'selesai' ? 'selected' : '' }}>
                                                Selesai</option>
                                        </select>
                                    </form>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.complaints.destroy', $complaint) }}" method="POST"
                                        style="display:inline-block" 
                                        onsubmit="return confirm('{{ $complaint->status === 'selesai' ? '⚠️ PERHATIAN ADMIN!\n\nKomplain ini sudah berstatus SELESAI dan menjadi TESTIMONI PUBLIK.\n\nJika dihapus, testimoni akan hilang dari landing page.\n\nYakin hapus?' : 'Yakin hapus komplain ini?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-message">Belum ada komplain.</td>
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
            /* Light Green Background */
            font-family: Arial, sans-serif;
        }

        /* Title */
        .page-title {
            color: #003b8e;
            /* Dark Green */
            font-size: 36px;
            /* Larger Title */
            font-weight: bold;
            /* Bold Title */
            margin-bottom: 20px;
        }

        /* Centering the button and title */
        .d-flex {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .mb-4 {
            margin-bottom: 30px;
            /* Adds some space below the title and button */
        }

        .btn-tambah {
            position: relative;
            top: 10px;
            /* Adjust the top margin to position it exactly where you want it */
            margin-bottom: 15px;
            /* Space between the button and title */
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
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
            width: 80%;
            max-width: 1200px;
            /* Prevent table from becoming too wide */
            border-collapse: collapse;
            background-color: #ffffff;
            /* White Background */
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #003b8e;
            /* Dark Green */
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

        /* Alternating Row Colors */
        tr:nth-child(odd) {
            background-color: #e2f0ff;
        }

        tr:nth-child(even) {
            background-color: #ffffff;
            /* White */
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

        /* Badge Testimoni Publik */
        .badge-testimoni {
            padding: 6px 12px;
            border-radius: 4px;
            background-color: #e8f5e9;
            color: #2e7d32;
            font-weight: bold;
            font-size: 12px;
            display: inline-block;
            border: 1px solid #4caf50;
        }

        /* Buttons */
        .btn-primary {
            background-color: #003b8e;
            /* Dark Green */
            border-color: #003b8e;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .btn-primary:hover {
            background-color: #003b8e;
            /* Darker Green */
        }

        .btn-warning {
            background-color: #ffeb3b;
            /* Yellow */
            color: black;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            border: none;
        }

        .btn-warning:hover {
            background-color: #fbc02d;
            /* Darker Yellow */
        }

        .btn-danger {
            background-color: #ef5350;
            /* Red */
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-danger:hover {
            background-color: #e53935;
            /* Darker Red */
        }

        .btn-success {
            background-color: #003b8e;
            /* Green for success */
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .btn-success:hover {
            background-color: #003b8e;
            /* Darker Green */
        }

        /* Status Dropdown for Admin */
        .status-dropdown {
            padding: 6px 10px;
            font-size: 13px;
            border-radius: 4px;
            border: 2px solid #003b8e;
            background-color: white;
            cursor: pointer;
            min-width: 100px;
        }

        /* Empty Message */
        .empty-message {
            text-align: center;
            padding: 15px;
            font-style: italic;
        }
    </style>

    {{-- JavaScript untuk konfirmasi perubahan status --}}
    <script>
        function confirmStatusChange(selectElement, currentStatus) {
            const newStatus = selectElement.value;
            
            // Jika mengubah ke status "selesai"
            if (newStatus === 'selesai' && currentStatus !== 'selesai') {
                const confirmed = confirm(
                    '⚠️ KONFIRMASI ADMIN\n\n' +
                    'Anda akan mengubah status komplain menjadi "SELESAI".\n\n' +
                    '📢 Komplain ini akan OTOMATIS muncul sebagai TESTIMONI PUBLIK di landing page.\n\n' +
                    '❌ Client tidak akan bisa mengedit komplain ini lagi.\n\n' +
                    'Lanjutkan?'
                );
                
                if (confirmed) {
                    selectElement.form.submit();
                } else {
                    // Reset ke status sebelumnya
                    selectElement.value = currentStatus;
                }
            } 
            // Jika mengubah dari "selesai" ke status lain
            else if (currentStatus === 'selesai' && newStatus !== 'selesai') {
                const confirmed = confirm(
                    '⚠️ PERHATIAN!\n\n' +
                    'Komplain ini sudah berstatus SELESAI dan menjadi TESTIMONI PUBLIK.\n\n' +
                    'Jika status diubah, komplain akan HILANG dari landing page.\n\n' +
                    'Yakin ingin mengubah status?'
                );
                
                if (confirmed) {
                    selectElement.form.submit();
                } else {
                    selectElement.value = currentStatus;
                }
            }
            // Perubahan status normal lainnya
            else {
                selectElement.form.submit();
            }
        }
    </script>
@endsection