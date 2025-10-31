<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen bg-gray-100">
        <!-- Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Security Reporting</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">User Dashboard</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div x-data="{ showButton: false }" 
             x-init="window.addEventListener('scroll', () => {
                 const nearBottom = (window.innerHeight + window.scrollY) >= (document.body.offsetHeight - 50);
                 showButton = nearBottom;
             })"
             class="py-6">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        {{-- Pesan sukses --}}
                        @if (session('success'))
                            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Filter Status -->
                        <form method="GET" action="" class="mb-4 flex items-center space-x-2">
                            <label for="status" class="font-medium">Filter Status:</label>
                            <div class="relative">
                                <select name="status" id="status" onchange="this.form.submit()"
                                class="border rounded px-3 py-2 pr-8 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>

                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                    <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 20 20" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 7l3 3 3-3" />
                                    </svg>
                                </div>
                            </div>
                        </form>

                        <!-- Tabel Laporan -->
                        <table class="w-full border-collapse border">
                            <thead>
                                <tr class="bg-gray-100 text-center">
                                    <th class="border px-4 py-2">No</th>
                                    <th class="border px-4 py-2">Tanggal</th>
                                    <th class="border px-4 py-2">Judul</th>
                                    <th class="border px-4 py-2">Status</th>
                                    <th class="border px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pagination['data'] as $report)
                                    <tr class="text-center">
                                        <td class="border px-4 py-2">{{ $pagination['from'] + $loop->index }}</td>
                                        <td class="border px-4 py-2">{{ $report->created_at->format('d/m/Y') }}</td>
                                        <td class="border px-4 py-2">{{ $report->title }}</td>
                                        <td class="border px-4 py-2">
                                            @php
                                                $status = strtolower($report->status);
                                            @endphp
                                            @if($status === 'pending')
                                                <span class="text-yellow-600 font-semibold">Menunggu</span>
                                            @elseif($status === 'verified')
                                                <span class="text-green-600 font-semibold">Disetujui</span>
                                            @elseif(in_array($status, ['rejected', 'ditolak']))
                                                <span class="text-red-600 font-semibold">Ditolak</span>
                                            @else
                                                <span class="text-gray-600 font-semibold">{{ ucfirst($status) }}</span>
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2 flex justify-center space-x-2">

                                            <!-- Tombol Detail -->
                                            <a href="{{ route('user.reports.show', $report->id) }}"
                                               class="inline-flex items-center bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>Detail
                                            </a>

                                            <!-- Tombol Edit -->
                                            <a href="{{ route('user.reports.edit', $report->id) }}"
                                               class="inline-flex items-center bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition-colors">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('user.reports.destroy', $report->id) }}" 
                                                method="POST" 
                                                onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="inline-flex items-center bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition-colors">
                                                    <i class="fas fa-trash mr-1"></i>Hapus
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center p-4">Belum ada laporan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-gray-500">
                                Menampilkan {{ $pagination['from'] }} - {{ $pagination['to'] }} dari {{ $pagination['total'] }} laporan
                            </div>
                            
                            @if($pagination['last_page'] > 1)
                                <div class="flex space-x-2">
                                    {{-- Previous Page --}}
                                    @if($pagination['current_page'] > 1)
                                        <a href="?page={{ $pagination['current_page'] - 1 }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                           class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif
                                    
                                    {{-- Page Numbers --}}
                                    @for($i = 1; $i <= $pagination['last_page']; $i++)
                                        @if($i == $pagination['current_page'])
                                            <span class="px-3 py-2 bg-blue-500 text-white rounded">{{ $i }}</span>
                                        @else
                                            <a href="?page={{ $i }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                               class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">{{ $i }}</a>
                                        @endif
                                    @endfor
                                    
                                    {{-- Next Page --}}
                                    @if($pagination['current_page'] < $pagination['last_page'])
                                        <a href="?page={{ $pagination['current_page'] + 1 }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                           class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Tombol kembali di bawah info pagination -->
                        <div class="mt-4 flex justify-center">
                            <a href="{{ route('user.dashboard') }}"
                               class="inline-flex items-center bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>