<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-2xl text-blue-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-900">Security Reporting</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">User Panel</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-yellow-600 to-orange-600 rounded-xl shadow-xl p-6 mb-8 text-white">
                <div class="flex items-center">
                    <i class="fas fa-edit text-3xl mr-4"></i>
                    <div>
                        <h2 class="text-3xl font-bold">Edit Laporan</h2>
                        <p class="text-yellow-100 mt-2">Perbarui informasi laporan keamanan Anda</p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-clipboard-list mr-2 text-blue-600"></i>
                        Form Edit Laporan
                    </h3>
                </div>
                <div class="p-6">
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                            <h4 class="text-red-800 font-semibold">Terjadi kesalahan:</h4>
                        </div>
                        <ul class="mt-2 text-red-700">
                            @foreach ($errors->all() as $error)
                                <li class="flex items-center">
                                    <i class="fas fa-dot-circle text-red-400 mr-2 text-xs"></i>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.reports.update', $report->id) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Row 1: Jenis dan Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag mr-2 text-blue-600"></i>Jenis Laporan
                            </label>
                            <select name="jenis" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" required>
                                <option value="Surat Terima Jaga" {{ $report->jenis == 'Surat Terima Jaga' ? 'selected' : '' }}>Surat Terima Jaga</option>
                                <option value="Kejadian" {{ $report->jenis == 'Kejadian' ? 'selected' : '' }}>Kejadian</option>
                                <option value="Patroli" {{ $report->jenis == 'Patroli' ? 'selected' : '' }}>Patroli</option>
                                <option value="P2K3" {{ $report->jenis == 'P2K3' ? 'selected' : '' }}>P2K3</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Tanggal
                            </label>
                            <input type="date" name="tanggal" value="{{ old('tanggal', $report->tanggal) }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" required>
                        </div>
                    </div>

                    <!-- Row 2: Lokasi dan Shift -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>Lokasi
                            </label>
                            <select name="lokasi" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" required>
                                <option value="Kuala Tanjung" {{ $report->lokasi == 'Kuala Tanjung' ? 'selected' : '' }}>Kuala Tanjung</option>
                                <option value="Tanjung Gading" {{ $report->lokasi == 'Tanjung Gading' ? 'selected' : '' }}>Tanjung Gading</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clock mr-2 text-blue-600"></i>Shift
                            </label>
                            <select name="shift" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" required>
                                <option value="1" {{ $report->shift == '1' ? 'selected' : '' }}>Shift 1</option>
                                <option value="2" {{ $report->shift == '2' ? 'selected' : '' }}>Shift 2</option>
                                <option value="3" {{ $report->shift == '3' ? 'selected' : '' }}>Shift 3</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 3: Judul -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-heading mr-2 text-blue-600"></i>Judul Laporan
                        </label>
                        <input type="text" name="judul" value="{{ old('judul', $report->judul) }}" placeholder="Masukkan judul laporan..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" required>
                    </div>

                    <!-- Row 4: Deskripsi -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-blue-600"></i>Deskripsi
                        </label>
                        <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi laporan secara detail..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none" required>{{ old('deskripsi', $report->deskripsi) }}</textarea>
                    </div>

                    <!-- Row 5: Lampiran -->
                    <div class="form-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-paperclip mr-2 text-blue-600"></i>Lampiran (opsional)
                        </label>
                        <div class="relative">
                            <input type="file" name="lampiran" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        @if ($report->lampiran)
                            <div class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm text-blue-800">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Lampiran saat ini: 
                                    <a href="{{ asset('storage/'.$report->lampiran) }}" target="_blank" class="text-blue-600 underline hover:text-blue-800">
                                        <i class="fas fa-download mr-1"></i>Lihat Lampiran
                                    </a>
                                </p>
                            </div>
                        @endif
                        <p class="mt-2 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Format: jpg, jpeg, png, pdf, doc, docx (maks. 2MB). Kosongkan jika tidak ingin mengganti lampiran.
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <a href="{{ route('user.reports.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Daftar
                        </a>

                        <button type="submit" 
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 text-white rounded-lg hover:from-yellow-700 hover:to-orange-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .form-group {
            transition: all 0.3s ease;
        }
        
        .form-group:hover {
            transform: translateY(-1px);
        }
        
        input:focus, select:focus, textarea:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .file-input:hover {
            background-color: #f8fafc;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slideInUp {
            animation: slideInUp 0.6s ease-out;
        }
    </style>
</body>
</html>