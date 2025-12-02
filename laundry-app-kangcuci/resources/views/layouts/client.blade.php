<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KangCuci Laundry')</title>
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
        <aside class="w-64 bg-gradient-to-b from-blue-600 to-blue-800 text-white flex flex-col shadow-xl flex-shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-blue-700 font-bold text-lg tracking-wide">
                <i data-lucide="washing-machine" class="w-6 h-6 mr-3"></i>
                KangCuci Laundry
            </div>

            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
                </a>

                <a href="{{ route('client.orders.create') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('client.orders.create') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Create Order
                </a>

                <a href="{{ route('client.orders.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('client.orders.index') || request()->routeIs('client.orders.show') || request()->routeIs('client.orders.edit') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i> My Orders
                </a>

                <a href="{{ route('status.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('status*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="package-check" class="w-5 h-5"></i> Status Laundry
                </a>

                <a href="{{ route('complaints.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('complaints*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="message-square" class="w-5 h-5"></i> Complaints
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('profile.edit') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i data-lucide="user" class="w-5 h-5"></i> Profile
                </a>
            </nav>

            <div class="p-4 border-t border-blue-700">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="flex items-center gap-3 px-4 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-lg transition">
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
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Client</span>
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