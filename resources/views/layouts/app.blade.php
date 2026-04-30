<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            transition: all 0.3s;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-green-800 text-white fixed h-full">
            <div class="p-5 border-b border-green-700">
                <h1 class="text-2xl font-bold">Admin Panel</h1>
            </div>
            <nav class="mt-5">
                <a href="{{ route('dashboard') }}" class="flex items-center p-3 hover:bg-green-700 transition">
                    <i class="fas fa-tachometer-alt w-6"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-green-700 transition">
                    <i class="fas fa-users w-6"></i>
                    <span class="ml-3">Anggota</span>
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-green-700 transition">
                    <i class="fas fa-church w-6"></i>
                    <span class="ml-3">Cabang & Ranting</span>
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-green-700 transition">
                    <i class="fas fa-chart-line w-6"></i>
                    <span class="ml-3">Laporan</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Navbar -->
            <div class="bg-white shadow-md p-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold">@yield('header')</h2>
                <div class="flex items-center space-x-4">
                    <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>