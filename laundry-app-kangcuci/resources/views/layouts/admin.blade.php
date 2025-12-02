<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Laundry')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 h-screen overflow-hidden flex">
    <div class="flex h-screen w-full">
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col shadow-xl flex-shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-gray-700 font-bold text-lg tracking-wide">
                <i data-lucide="washing-machine" class="w-6 h-6 mr-3 text-blue-400"></i>
                KangCuci Laundry
            </div>

            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard Admin
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.orders*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i> Orders
                </a>

                <a href="{{ route('admin.services.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.services*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="tag" class="w-5 h-5"></i> Services
                </a>

                

                <a href="{{ route('admin.drivers.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.drivers*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="truck" class="w-5 h-5"></i> Drivers
                </a>

                <!-- status user -->

                <a href="{{ route('admin.transaksis.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.transaksis*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="receipt" class="w-5 h-5"></i> Transaksi
                </a>

                <a href="{{ route('admin.complaints.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.complaints*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="message-square-warning" class="w-5 h-5"></i> Complaints
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('profile.edit') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <i data-lucide="user" class="w-5 h-5"></i> Profile
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="flex items-center gap-3 px-4 py-2 text-red-400 hover:text-red-300 hover:bg-gray-800 rounded-lg transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col relative overflow-hidden">
            <header class="bg-white h-16 shadow-sm flex items-center justify-between px-8 z-10">
                <h2 class="text-xl font-bold text-gray-800">@yield('header_title')</h2>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Admin</span>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 bg-[#f1f5f9]">
                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-5 shadow-sm">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-5 shadow-sm">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>