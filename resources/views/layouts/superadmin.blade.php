<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="inalumtheme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Super Admin SOG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-base-200">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-base-100 shadow-md h-screen fixed flex flex-col justify-between">
            <div>
                <div class="p-4 font-bold text-lg border-b">Super Admin SOG</div>
                <nav class="p-4 space-y-2">
                    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"><span>Dashboard</span></a>
                    <a href="{{ route('superadmin.reports.index') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"><span>Semua Laporan</span></a>
                    <a href="{{ route('superadmin.reports.create') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"><span>Tambah Laporan</span></a>
                </nav>
            </div>

            <!-- Tombol Logout -->
            <div class="p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                        class="w-full bg-red-500 text-white font-semibold py-2 rounded text-center hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </aside>
     
        <!-- Main Content -->
        <div class="flex-1 ml-64 p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>
