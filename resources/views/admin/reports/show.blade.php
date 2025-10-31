<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">Security Reporting</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Admin Dashboard</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl shadow-xl p-6 mb-8 text-white">
                <div class="flex items-center">
                    <i class="fas fa-file-alt text-3xl mr-4"></i>
                    <div>
                        <h2 class="text-3xl font-bold">Detail Laporan</h2>
                        <p class="text-green-100 mt-2">Informasi lengkap laporan keamanan</p>
                    </div>
                </div>
            </div>

            <!-- Detail Card -->
            <div class="bg-white rounded-xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-info-circle mr-2 text-green-600"></i>
                        Informasi Laporan
                    </h3>
                </div>
                <div class="p-6">
                    @include('admin.reports.partials.stj_detail', ['report' => $report])
                </div>
                
                <!-- Action Buttons -->
                <div class="bg-gray-50 px-6 py-4 border-t">
                    <div class="flex justify-between items-center">
                        <a href="{{ route('admin.reports.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Daftar Laporan
                        </a>
                        
                        <div class="flex space-x-3">
                            <!-- Export Word -->
                            <a href="{{ route('admin.reports.export', $report->id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-file-word mr-2"></i>
                                Export Word
                            </a>
                            
                            @if($report->status === 'pending')
                                <!-- Verifikasi -->
                                <form action="{{ route('admin.reports.verify', $report->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" 
                                            class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-check mr-2"></i>
                                        Verifikasi
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>