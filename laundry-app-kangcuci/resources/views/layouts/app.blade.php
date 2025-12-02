<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laundry Admin') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scripts -->
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            position: fixed;
            height: 100%;
            background: #0d6efd;
            color: #fff;
            padding: 20px;
        }

        .sidebar a {
            text-decoration: none;
            font-size: 16px;
            padding: 8px 0;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{-- {{ $slot }} --}}
            {{ $slot ?? '' }}
        </main>
    </div>
    {{-- 
    <div class="d-flex"> 

        <!-- SIDEBAR -->
        <div class="sidebar">
            <h4 class="mb-4"> Laundry</h4>

            <a class="d-block text-white" href="{{ route('dashboard') }}">Dashboard Staff</a>
            <a class="d-block text-white" href="{{ route('admin.orders.index') }}">Orders</a>
            <a class="d-block text-white" href="{{ route('admin.services.index') }}">Services</a>
            <a class="d-block text-white" href="{{ route('admin.status.index') }}">Status Laundry</a>
        </div>  --}}

    {{-- <!-- CONTENT -->
    <div class="flex-grow-1" style="margin-left:260px; padding:24px;">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div> --}}

    </div>
</body>

</html>
