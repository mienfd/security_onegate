<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="inalumtheme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>User</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-base-200">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-base-100 shadow-md h-screen fixed flex flex-col justify-between">
            <!-- Bagian Atas -->
            <div>
                <div class="p-4 font-bold text-lg border-b">User</div>
                <nav class="p-4 space-y-2">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"> <span>Dashboard</span></a>
                    <a href="{{ route('user.reports.index') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"> <span>Laporan Saya</span></a>
                    <a href="{{ route('user.reports.create') }}" class="flex items-center space-x-2 p-2 rounded hover:bg-base-200"> <span>Buat Laporan</span></a>
                </nav>
            </div>

            <!-- Bagian Bawah (Logout) -->
            <div class="p-4 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-2 p-2 rounded bg-red-500 text-white hover:bg-red-600">
                         <span>Logout</span>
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