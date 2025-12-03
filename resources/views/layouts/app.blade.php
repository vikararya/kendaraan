<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow mb-6">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-800">Vehicle Admin</a>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">{{ auth()->user()->name ?? 'Guest' }}</span>
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700">Logout</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row">

            <!-- Sidebar -->
            <aside class="w-full md:w-64 bg-white shadow rounded-lg mb-6 md:mb-0 md:mr-6 p-4">
                <ul class="space-y-2">
                    <li><a href="{{ route('dashboard') }}" class="block px-2 py-2 rounded hover:bg-gray-100 {{ request()->is('dashboard') ? 'bg-gray-100 font-semibold' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('vehicles.index') }}" class="block px-2 py-2 rounded hover:bg-gray-100 {{ request()->is('vehicles*') ? 'bg-gray-100 font-semibold' : '' }}">Kendaraan</a></li>
                    <li><a href="{{ route('drivers.index') }}" class="block px-2 py-2 rounded hover:bg-gray-100 {{ request()->is('drivers*') ? 'bg-gray-100 font-semibold' : '' }}">Driver</a></li>
                    <li><a href="{{ route('bookings.index') }}" class="block px-2 py-2 rounded hover:bg-gray-100 {{ request()->is('bookings*') ? 'bg-gray-100 font-semibold' : '' }}">Booking</a></li>
                    <li><a href="{{ route('report.index') }}" class="block px-2 py-2 rounded hover:bg-gray-100 {{ request()->is('report*') ? 'bg-gray-100 font-semibold' : '' }}">Laporan</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
