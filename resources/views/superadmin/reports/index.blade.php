<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Semua Laporan - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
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
                        <span class="text-gray-700">Superadmin Dashboard</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-6">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        {{-- Pesan sukses --}}
                        @if (session('success'))
                            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Header Card -->
                        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-xl p-6 mb-8 text-white">
                            <div class="flex items-center">
                                <i class="fas fa-list-alt text-3xl mr-4"></i>
                                <div>
                                    <h2 class="text-3xl font-bold">Daftar Semua Laporan</h2>
                                    <p class="text-purple-100 mt-2">Kelola dan monitor semua laporan keamanan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Status -->
                        <form method="GET" action="" class="mb-6 flex items-center space-x-4">
                            <label for="status" class="font-semibold text-gray-700">Filter Status:</label>
                            <div class="relative">
                                <select name="status" id="status" onchange="this.form.submit()"
                                class="border rounded-lg px-4 py-2 pr-8 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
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
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300 rounded-lg overflow-hidden">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-100 to-gray-200 text-center">
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">No</th>
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">Tanggal</th>
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">Judul</th>
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">Status</th>
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">Dibuat Oleh</th>
                                        <th class="border border-gray-300 px-4 py-3 font-semibold text-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pagination['data'] as $report)
                                        <tr class="text-center hover:bg-gray-50 transition-colors">
                                            <td class="border border-gray-300 px-4 py-3">{{ $pagination['from'] + $loop->index }}</td>
                                            <td class="border border-gray-300 px-4 py-3">{{ $report->created_at->format('d/m/Y') }}</td>
                                            <td class="border border-gray-300 px-4 py-3 font-medium">{{ $report->title }}</td>
                                            <td class="border border-gray-300 px-4 py-3">
                                                @php
                                                    $status = strtolower($report->status);
                                                @endphp
                                                @if($status === 'pending')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-clock mr-1"></i>Menunggu
                                                    </span>
                                                @elseif($status === 'verified')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i>Disetujui
                                                    </span>
                                                @elseif(in_array($status, ['rejected', 'ditolak']))
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times mr-1"></i>Ditolak
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                        {{ ucfirst($status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="border border-gray-300 px-4 py-3">
                                                @php
                                                    $roleMap = [
                                                        1 => 'superadmin',
                                                        2 => 'admin', 
                                                        3 => 'user'
                                                    ];
                                                    $role = $roleMap[$report->created_by] ?? 'user';
                                                @endphp
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if($role === 'superadmin') bg-purple-100 text-purple-800
                                                    @elseif($role === 'admin') bg-green-100 text-green-800
                                                    @else bg-blue-100 text-blue-800 @endif">
                                                    <i class="fas 
                                                        @if($role === 'superadmin') fa-crown
                                                        @elseif($role === 'admin') fa-user-shield
                                                        @else fa-user @endif mr-1"></i>
                                                    {{ ucfirst($role) }}
                                                </span>
                                            </td>
                                            <td class="border border-gray-300 px-4 py-3">
                                                <div class="flex justify-center space-x-2">
                                                    <!-- Detail -->
                                                    <a href="{{ route('superadmin.reports.show', $report->id) }}"
                                                       class="inline-flex items-center bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600 transition-colors">
                                                        <i class="fas fa-eye mr-1"></i>Detail
                                                    </a>

                                                    @if($status === 'pending')
                                                        <!-- Verifikasi -->
                                                        <form action="{{ route('superadmin.reports.verify', $report->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit"
                                                                class="inline-flex items-center bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition-colors">
                                                                <i class="fas fa-check mr-1"></i>Verifikasi
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Tolak -->
                                                        <button type="button"
                                                                class="inline-flex items-center bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition-colors"
                                                                onclick="openRejectModal({{ $report->id }})">
                                                            <i class="fas fa-times mr-1"></i>Tolak
                                                        </button>
                                                    @endif
                                                    
                                                    <!-- Hapus -->
                                                    <form action="{{ route('superadmin.reports.destroy', $report->id) }}" method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center bg-red-700 text-white px-3 py-1 rounded hover:bg-red-800 transition-colors">
                                                            <i class="fas fa-trash mr-1"></i>Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center p-8 text-gray-500">
                                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                                <p class="text-lg">Belum ada laporan.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6 flex justify-between items-center">
                            <div class="text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                Menampilkan {{ $pagination['from'] }} - {{ $pagination['to'] }} dari {{ $pagination['total'] }} laporan
                            </div>
                            
                            @if($pagination['last_page'] > 1)
                                <div class="flex space-x-2">
                                    {{-- Previous Page --}}
                                    @if($pagination['current_page'] > 1)
                                        <a href="?page={{ $pagination['current_page'] - 1 }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                           class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition-colors">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif
                                    
                                    {{-- Page Numbers --}}
                                    @for($i = 1; $i <= $pagination['last_page']; $i++)
                                        @if($i == $pagination['current_page'])
                                            <span class="px-3 py-2 bg-purple-500 text-white rounded">{{ $i }}</span>
                                        @else
                                            <a href="?page={{ $i }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                               class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition-colors">{{ $i }}</a>
                                        @endif
                                    @endfor
                                    
                                    {{-- Next Page --}}
                                    @if($pagination['current_page'] < $pagination['last_page'])
                                        <a href="?page={{ $pagination['current_page'] + 1 }}{{ request('status') ? '&status=' . request('status') : '' }}" 
                                           class="px-3 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition-colors">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Tombol kembali -->
                        <div class="mt-4 flex justify-center">
                            <a href="{{ route('superadmin.dashboard') }}"
                               class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali ke Dashboard
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tolak -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-xl shadow-2xl w-96 max-w-md mx-4">
            <div class="flex items-center mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                <h2 class="text-xl font-bold text-gray-800">Tolak Laporan</h2>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="alasan_ditolak" required 
                              class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors resize-none"
                              rows="4" placeholder="Masukkan alasan penolakan..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                        <i class="fas fa-times mr-1"></i>Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                        <i class="fas fa-ban mr-1"></i>Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Modal Tolak
    function openRejectModal(reportId) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = `/superadmin/reports/${reportId}/reject`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    </script>
</body>
</html>