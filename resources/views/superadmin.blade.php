<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin Dashboard - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <style>
        body {background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #3b82f6 100%);min-height: 100vh;}
        .navbar {background: rgba(15,23,42,.9);backdrop-filter: blur(10px);border-bottom: 1px solid rgba(59,130,246,.3);height:64px;position:sticky;top:0;z-index:60}
        .hero {background: linear-gradient(135deg, rgba(30,58,138,.8), rgba(59,130,246,.6));backdrop-filter: blur(10px);border: 1px solid rgba(59,130,246,.3)}
        .card {background: rgba(15,23,42,.8);backdrop-filter: blur(10px);border: 1px solid rgba(59,130,246,.3);position: relative;z-index: 1}
        .btn-primary {background: linear-gradient(45deg,#1e40af,#3b82f6);border:none}
        .btn-primary:hover {background: linear-gradient(45deg,#1d4ed8,#2563eb)}
        .btn-accent {background: linear-gradient(45deg,#0ea5e9,#06b6d4);border:none}
        .btn-accent:hover {background: linear-gradient(45deg,#0284c7,#0891b2)}
        .btn-error {background: linear-gradient(45deg,#dc2626,#ef4444);border:none}
        .btn-error:hover {background: linear-gradient(45deg,#b91c1c,#dc2626)}
    </style>
</head>
<body>
    <div class="navbar shadow-lg">
        <div class="max-w-7xl mx-auto w-full px-4 flex items-center justify-between h-14">
            <a class="text-white font-semibold">Security Reporting</a>
            <div class="flex items-center gap-2">
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-circle">
                        <div class="indicator">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            @isset($notifPending)
                            <span class="badge badge-xs indicator-item bg-red-500 border-0">{{ $notifPending }}</span>
                            @endisset
                        </div>
                    </label>
                    <div tabindex="0" class="mt-3 z-[9999] card card-compact dropdown-content w-80 bg-base-100 shadow">
                        <div class="card-body">
                            <h3 class="font-bold text-lg">Notifikasi</h3>
                            <ul class="space-y-2 max-h-64 overflow-auto">
                                @forelse(($notifList ?? []) as $n)
                                <li class="text-sm flex justify-between items-center">
                                    <span class="text-gray-700">{{ $n['title'] }}</span>
                                    <span class="px-2 py-0.5 text-xs rounded bg-red-500 text-white">{{ $n['status'] }}</span>
                                </li>
                                @empty
                                <li class="text-sm text-gray-500">Tidak ada notifikasi.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost p-0">
                        <div class="avatar placeholder">
                            <div class="bg-warning text-warning-content rounded-full w-8 h-8 flex items-center justify-center">
                                <span class="text-xs">S</span>
                            </div>
                        </div>
                    </label>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-2 z-[9999] p-2 shadow bg-base-100 rounded-box w-52">
                        <li><a href="/profile">Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="w-full text-left">Logout</button></form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto p-6">
        @if(($notifPending ?? 0) > 0)
        <div class="mb-4 bg-white/80 rounded-lg border border-blue-200 shadow p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-blue-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a6 6 0 00-6 6v2.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 10.586V8a6 6 0 00-6-6z" /><path d="M10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg>
                    <span>{{ $notifPending }} laporan menunggu verifikasi</span>
                </div>
                <a href="/superadmin/reports" class="text-blue-700 hover:underline text-sm">Lihat</a>
            </div>
        </div>
        @endif

        <div class="hero bg-base-100 rounded-lg shadow-lg p-8 mb-6">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold">Super Admin Dashboard</h1>
                    <p class="py-6">Selamat datang di panel super admin. Anda memiliki akses penuh untuk mengelola sistem dan semua laporan keamanan.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">Kelola Laporan</h2>
                    <p>Lihat dan edit laporan keamanan</p>
                    <div class="card-actions justify-end">
                        <a href="/superadmin/reports" class="btn btn-primary">Kelola Laporan</a>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">Input Laporan</h2>
                    <p>Buat laporan keamanan baru</p>
                    <div class="card-actions justify-end">
                        <a href="/superadmin/reports/create" class="btn btn-primary">Buat Laporan</a>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">Export & Hapus Semua</h2>
                    <p>Export laporan atau hapus semua data</p>
                    <div class="card-actions justify-end">
                        <a href="/superadmin/reports/export/excel" class="btn btn-primary">Export</a>
                        <form method="POST" action="/superadmin/reports/delete-all" class="inline" onsubmit="return confirm('Yakin ingin menghapus semua laporan? Tindakan ini tidak dapat dibatalkan!');">
                            @csrf
                            <button type="submit" class="btn btn-error">Hapus Semua</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl md:col-span-3">
                <div class="card-body">
                    <h2 class="card-title">Manajemen User</h2>
                    <p>Tambah, edit, reset password, dan hapus akun pengguna</p>
                    <div class="card-actions justify-end">
                        <a href="/superadmin/users" class="btn btn-accent">Kelola User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>