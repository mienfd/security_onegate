<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Baru - Security Reporting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-purple-50 to-indigo-100 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-2xl text-purple-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-900">Security Reporting</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Superadmin Panel</span>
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
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-xl p-6 mb-8 text-white">
                <div class="flex items-center">
                    <i class="fas fa-plus-circle text-3xl mr-4"></i>
                    <div>
                        <h2 class="text-3xl font-bold">Buat Laporan Baru</h2>
                        <p class="text-purple-100 mt-2">Isi form di bawah untuk membuat laporan keamanan baru</p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-clipboard-list mr-2 text-purple-600"></i>
                        Form Input Laporan
                    </h3>
                </div>
                <div class="p-8">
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

                <form action="{{ route('superadmin.reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="reportForm">
                    @csrf
                    
                    <!-- Row 1: Jenis dan Lokasi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag mr-2 text-purple-600"></i>Jenis Laporan
                            </label>
                            <select id="jenisSelect" name="jenis" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Surat Terima Jaga">Surat Terima Jaga</option>
                            <option value="Kejadian">Kejadian</option>
                            <option value="Patroli">Patroli</option>
                            <option value="P2K3">P2K3</option>
                        </select>
                    </div>

                    <!-- Kejadian Fields (KT & TG) -->
                    <div id="kejadianFields" class="space-y-6 hidden">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">1. Data Umum Laporan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal dan Waktu Kejadian</label>
                                    <input type="datetime-local" name="kejadian_tanggal_waktu" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Perihal</label>
                                    <input type="text" name="kejadian_perihal" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Perihal kejadian">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Kejadian</label>
                                    <input type="text" name="kejadian_tempat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Lokasi kejadian">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tim Penindak</label>
                                    <input type="text" name="kejadian_tim_penindak" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Nama tim penindak">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pelapor (Tim, Shift, Nama)</label>
                                    <input type="text" name="kejadian_nama_pelapor" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Contoh: Team Bravo, Shift 2, Budi">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Peran/Jabatan Pelapor</label>
                                    <input type="text" name="kejadian_peran_pelapor" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Jabatan pelapor">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Kejadian</label>
                                    <select name="kejadian_kategori" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Pencurian">Pencurian</option>
                                        <option value="Penyalahgunaan">Penyalahgunaan</option>
                                        <option value="Narkoba">Narkoba</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">2. Data Pelaku</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pelaku 1</label>
                                    <input type="text" name="pelaku_1_nama" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Usia Pelaku</label>
                                    <input type="number" min="0" name="pelaku_1_usia" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Peran Pelaku</label>
                                    <input type="text" name="pelaku_1_peran" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                                    <input type="text" name="pelaku_1_alamat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status (mis. Berkeluarga)</label>
                                    <input type="text" name="pelaku_1_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pekerjaan/Instansi</label>
                                    <input type="text" name="pelaku_1_pekerjaan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pelaku 2 (Jika ada)</label>
                                    <input type="text" name="pelaku_2_nama" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">3. Kronologi Kejadian</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kronologi Singkat</label>
                                    <textarea name="kronologi_singkat" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Ringkasan kronologi"></textarea>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Petugas yang Mengamankan</label>
                                        <input type="text" name="petugas_mengamankan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tindakan yang Dilakukan</label>
                                        <input type="text" name="tindakan_dilakukan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">4. Barang Bukti</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Barang Bukti</label>
                                    <input type="text" name="barang_bukti_jenis" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah</label>
                                    <input type="number" min="0" name="barang_bukti_jumlah" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-paperclip mr-2 text-purple-600"></i>Foto Barang Bukti</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                        <input type="file" name="barang_bukti_foto[]" multiple accept="image/*" class="hidden" id="bbLampiranInput">
                                        <label for="bbLampiranInput" class="cursor-pointer">
                                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                            <p class="text-sm text-gray-600">Klik untuk memilih foto (bisa lebih dari satu)</p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">5. Tindakan & Penyerahan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tindakan di TKP</label>
                                    <input type="text" name="tindakan_tkp" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Penyerahan ke Pihak Berwenang</label>
                                    <input type="text" name="penyerahan_pihak" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Nama instansi / keterangan">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pendamping Pemeriksaan</label>
                                    <input type="text" name="pendamping_pemeriksaan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">6. Lampiran</h4>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                <input type="file" name="lampiran[]" multiple accept="image/*,.pdf,.doc,.docx" class="hidden" id="kejLampiranInput">
                                <label for="kejLampiranInput" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-sm text-gray-600">Klik untuk memilih file lampiran (opsional)</p>
                                </label>
                            </div>
                        </div>
                    </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>Lokasi
                            </label>
                            <select id="lokasiSelect" name="lokasi" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors" required>
                                <option value="Kuala Tanjung">Kuala Tanjung</option>
                                <option value="Tanjung Gading">Tanjung Gading</option>
                                <option value="Pemadam Kebakaran">Pemadam Kebakaran</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2.5: Field khusus STJ di Tanjung Gading -->
                    <div id="tgExtraFields" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar-day mr-2 text-purple-600"></i>Hari & Tanggal
                            </label>
                            <input type="date" id="hariTanggal" name="hari_tanggal" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-stopwatch mr-2 text-purple-600"></i>Waktu Saat Input Laporan
                            </label>
                            <input type="time" id="waktuInput" name="waktu_input" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-users mr-2 text-purple-600"></i>Jumlah Personil
                            </label>
                            <input type="number" min="0" id="jumlahPersonil" name="jumlah_personil" placeholder="Masukkan jumlah personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-id-badge mr-2 text-purple-600"></i>Keterangan Personil
                            </label>
                            <select id="ketPersonil" name="keterangan_personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="Lengkap">Lengkap</option>
                                <option value="Tidak Lengkap">Tidak Lengkap</option>
                            </select>
                        </div>

                        <div id="alasanWrapper" class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment-dots mr-2 text-purple-600"></i>Alasan (jika Tidak Lengkap)
                            </label>
                            <input type="text" id="alasanPersonil" name="alasan_personil" placeholder="Tulis alasan ketidaklengkapan personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                        </div>

                        <!-- Field tambahan untuk STJ Tanjung Gading -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-handshake mr-2 text-purple-600"></i>Team Penyerah Tugas
                            </label>
                            <select id="teamPenyerah" name="team_penyerah" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                <option value="">-- Pilih Team --</option>
                                <option value="Team A">Team A</option>
                                <option value="Team B">Team B</option>
                                <option value="Team C">Team C</option>
                                <option value="Team D">Team D</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user mr-2 text-purple-600"></i>Nama Penyerah Tugas
                            </label>
                            <input type="text" id="namaPenyerah" name="nama_penyerah" placeholder="Masukkan nama lengkap penyerah tugas" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                            <p class="mt-1 text-xs text-red-500">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Harus nama lengkap
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-handshake mr-2 text-purple-600"></i>Team Penerima Tugas
                                </label>
                                <select id="teamPenerima" name="team_penerima" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                    <option value="">-- Pilih Team --</option>
                                    <option value="Team A">Team A</option>
                                    <option value="Team B">Team B</option>
                                    <option value="Team C">Team C</option>
                                    <option value="Team D">Team D</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user mr-2 text-purple-600"></i>Nama Penerima Tugas
                                </label>
                                <input type="text" id="namaPenerima" name="nama_penerima" placeholder="Masukkan nama lengkap penerima tugas" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                <p class="mt-1 text-xs text-red-500">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Harus nama lengkap
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-shield-alt mr-2 text-purple-600"></i>Situasi
                                </label>
                                <select id="situasi" name="situasi_tg" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                    <option value="">-- Pilih Situasi --</option>
                                    <option value="Aman">Aman</option>
                                    <option value="Tidak Aman">Tidak Aman</option>
                        </select>
                    </div>

                    <!-- Penjelasan Situasi dipindahkan agar muncul tepat di bawah Situasi -->
                    <div id="situasiWrapper" class="form-group md:col-span-2 hidden">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>Penjelasan Situasi Tidak Aman
                        </label>
                        <textarea id="penjelasanSituasi" name="penjelasan_situasi_tg" rows="3" placeholder="Jelaskan kondisi yang tidak aman..." class="w-full px-4 py-3 border border-red-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors resize-none"></textarea>
                    </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-cloud mr-2 text-purple-600"></i>Cuaca
                                </label>
                                <select id="cuaca" name="cuaca_tg" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                    <option value="">-- Pilih Cuaca --</option>
                                    <option value="Cerah">Cerah</option>
                                    <option value="Mendung">Mendung</option>
                                    <option value="Hujan">Hujan</option>
                        </select>
                            </div>
                        </div>

                        

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-star mr-2 text-purple-600"></i>Hal Menonjol
                            </label>
                            <textarea id="halMenonjol" name="hal_menonjol_tg" rows="5" placeholder="Jelaskan hal-hal menonjol yang terjadi..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none"></textarea>
                        </div>

                    

                        <!-- CCTV Section -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-video mr-2 text-purple-600"></i>CCTV
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTV" name="jumlah_cctv" placeholder="Masukkan jumlah CCTV aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Tidak Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTVTidakAktif" name="jumlah_cctv_tidak_aktif" placeholder="Masukkan jumlah CCTV tidak aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                                <div id="lokasiCCTVTidakAktifWrapper" class="hidden md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi CCTV Tidak Aktif</label>
                                    <input type="text" id="lokasiCCTVTidakAktif" name="lokasi_cctv_tidak_aktif" placeholder="Lokasi CCTV yang tidak aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                            </div>
                        </div>

                        <!-- Rumah Sakit Section -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-hospital mr-2 text-purple-600"></i>Rumah Sakit
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ISOMAN</label>
                                    <input type="text" id="isoman" name="isoman" placeholder="Masukkan informasi ISOMAN" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Rawat Inap</label>
                                    <input type="text" id="rawatInap" name="rawat_inap" placeholder="Masukkan informasi Rawat Inap" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Dokter Jaga</label>
                                    <input type="text" id="dokterJaga" name="dokter_jaga" placeholder="Masukkan informasi Dokter Jaga" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                                </div>
                            </div>
                        </div>


                        <!-- Checklist Pejabat Pimpinan PT INALUM -->
                        <div class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-users-cog mr-2 text-purple-600"></i>Pejabat Pimpinan PT INALUM
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="border border-gray-300 rounded-lg divide-y divide-gray-200">
                                    <div class="flex items-center justify-between p-3 bg-white">
                                        <span class="text-sm font-medium text-gray-700">Dirut PT INALUM Ibu MELATI SARNITA</span>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="dirut_status" value="Ada di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-green-600">Ada di Tempat</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="dirut_status" value="Tidak di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-red-600">Tidak di Tempat</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between p-3 bg-white">
                                        <span class="text-sm font-medium text-gray-700">Dir Ops PT INALUM Bapak IVAN ERMISYAM</span>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_ops_status" value="Ada di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-green-600">Ada di Tempat</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_ops_status" value="Tidak di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-red-600">Tidak di Tempat</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between p-3 bg-white">
                                        <span class="text-sm font-medium text-gray-700">Dir Hucab Bapak BENNY ALEXANDER FD. WIHOHO</span>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_hucab_status" value="Ada di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-green-600">Ada di Tempat</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_hucab_status" value="Tidak di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-red-600">Tidak di Tempat</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="border border-gray-300 rounded-lg divide-y divide-gray-200">
                                    <div class="flex items-center justify-between p-3 bg-white">
                                        <span class="text-sm font-medium text-gray-700">Dir Pengembangan Bapak ARIF HAENDRA</span>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_pengembangan_status" value="Ada di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-green-600">Ada di Tempat</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_pengembangan_status" value="Tidak di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-red-600">Tidak di Tempat</span>
                                            </label>
                                        </div>
                    </div>

                                    <div class="flex items-center justify-between p-3 bg-white">
                                        <span class="text-sm font-medium text-gray-700">Dir Keuangan Bapak KEN PERMANA</span>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_keuangan_status" value="Ada di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-green-600">Ada di Tempat</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="dir_keuangan_status" value="Tidak di Tempat" class="mr-2 text-purple-600">
                                                <span class="text-sm text-red-600">Tidak di Tempat</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Briefing Safety atau Arahan -->
                    <div id="briefingSection" class="form-group md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-4">
                            <i class="fas fa-clipboard-check mr-2 text-purple-600"></i>Briefing Safety atau Arahan
                        </label>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_1_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">1. Selalu Berdoa sebelum memulai pekerjaan, Utamakan Faktor keamanan, dan keselamatan kerja.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_2_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">2. Tingkatkan pengamanan/penjagaan, dan jaga kesehatan personel pada saat bertugas.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_3_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">3. Dalam melaksanakan tugas, saling kerjasama dan kordinasi hal hal yang kurang paham.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_4_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">4. Tingkatkan pengamanan/penjagaan di titik titik tertentu serta pemeriksaan kendaraan keluar masuk di Pos 1 selalu teliti dan selalu humanis.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_5_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">5. Bekerja dengan ikhlas, teliti, peka terhadap sesuatu yang Terjadi, sesuai dengan SOP.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_6_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">6. Laksanakan Tugas dengan penuh Rasa Tanggung jawab, Dan Selalu Tingkatkan Kewaspadaan di areal jaga.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_7_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">7. Lapor cepat temu cepat terhadap perkembangan Situasi yang terjadi di areal kerja.</span>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <input type="checkbox" name="briefing_8_tg" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <span class="text-sm font-medium text-gray-700">8. Selalu bersikap jujur, terbuka dan Loyalitas dalam pelaksanaan tugas.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Lampiran untuk Tanjung Gading -->
                    <div id="tgLampiranSection" class="form-group md:col-span-2 hidden">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-paperclip mr-2 text-purple-600"></i>Lampiran (opsional)
                        </label>
                        <div class="space-y-4">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-400 transition-colors">
                                <input type="file" name="lampiran[]" multiple accept="image/*,.pdf,.doc,.docx" class="hidden" id="tgLampiranInput">
                                <label for="tgLampiranInput" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                    <p class="text-lg font-medium text-gray-600 mb-2">Klik untuk memilih file atau drag & drop</p>
                                    <p class="text-sm text-gray-500">Format: JPG, PNG, PDF, DOC, DOCX (maks. 5MB per file)</p>
                                    <p class="text-xs text-gray-400 mt-1">Dapat mengunggah multiple foto</p>
                                </label>
                            </div>
                            <div id="tgFilePreview" class="hidden">
                                <p class="text-sm font-medium text-gray-700 mb-2">File yang dipilih:</p>
                                <div id="tgFileList" class="space-y-2"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Field khusus STJ di Kuala Tanjung -->
                    <div id="ktExtraFields" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-calendar-day mr-2 text-blue-600"></i>Hari & Tanggal
                            </label>
                            <input type="date" id="hariTanggalKT" name="hari_tanggal" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-stopwatch mr-2 text-blue-600"></i>Waktu Input Laporan
                            </label>
                            <input type="time" id="waktuInputKT" name="waktu_input" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-users mr-2 text-blue-600"></i>Jumlah Personil
                            </label>
                            <input type="number" min="0" id="jumlahPersonilKT" name="jumlah_personil" placeholder="Masukkan jumlah personil" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-id-badge mr-2 text-blue-600"></i>Keterangan Personil
                            </label>
                            <select id="ketPersonilKT" name="keterangan_personil" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="Lengkap">Lengkap</option>
                                <option value="Tidak Lengkap">Tidak Lengkap</option>
                            </select>
                        </div>

                        <div id="alasanWrapperKT" class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-comment-dots mr-2 text-blue-600"></i>Alasan (jika Tidak Lengkap)
                            </label>
                            <input type="text" id="alasanPersonilKT" name="alasan_personil" placeholder="Tulis alasan ketidaklengkapan personil" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-handshake mr-2 text-blue-600"></i>Team Penyerah Tugas
                            </label>
                            <select id="teamPenyerahKT" name="team_penyerah" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Team --</option>
                                <option value="Team A">Team A</option>
                                <option value="Team B">Team B</option>
                                <option value="Team C">Team C</option>
                                <option value="Team D">Team D</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-user mr-2 text-blue-600"></i>Nama Penyerah Tugas
                            </label>
                            <input type="text" id="namaPenyerahKT" name="nama_penyerah" placeholder="Masukkan nama lengkap penyerah tugas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <p class="mt-1 text-xs text-red-500">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Harus nama lengkap
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-handshake mr-2 text-blue-600"></i>Team Penerima Tugas
                            </label>
                            <select id="teamPenerimaKT" name="team_penerima" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Team --</option>
                                <option value="Team A">Team A</option>
                                <option value="Team B">Team B</option>
                                <option value="Team C">Team C</option>
                                <option value="Team D">Team D</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-user mr-2 text-blue-600"></i>Nama Penerima Tugas
                            </label>
                            <input type="text" id="namaPenerimaKT" name="nama_penerima" placeholder="Masukkan nama lengkap penerima tugas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <p class="mt-1 text-xs text-red-500">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Harus nama lengkap
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-shield-alt mr-2 text-blue-600"></i>Situasi
                            </label>
                            <select id="situasiKT" name="situasi_kt" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Situasi --</option>
                                <option value="Aman">Aman</option>
                                <option value="Tidak Aman">Tidak Aman</option>
                            </select>
                        </div>
                        <div id="situasiWrapperKT" class="form-group md:col-span-2 hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>Penjelasan Situasi Tidak Aman
                            </label>
                            <textarea id="penjelasanSituasiKT" name="penjelasan_situasi_kt" rows="3" placeholder="Jelaskan kondisi yang tidak aman..." class="w-full px-3 py-2 border border-red-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors resize-none"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-cloud mr-2 text-blue-600"></i>Cuaca
                            </label>
                            <select id="cuacaKT" name="cuaca_kt" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Cuaca --</option>
                                <option value="Cerah">Cerah</option>
                                <option value="Mendung">Mendung</option>
                                <option value="Hujan">Hujan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-star mr-2 text-blue-600"></i>Hal Menonjol
                            </label>
                            <textarea id="halMenonjolKT" name="hal_menonjol_kt" rows="3" placeholder="Jelaskan hal-hal menonjol yang terjadi..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"></textarea>
                        </div>

                        <!-- CCTV Section untuk Kuala Tanjung -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-video mr-2 text-blue-600"></i>CCTV
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTVKT" name="jumlah_cctv" placeholder="Masukkan jumlah CCTV aktif" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Tidak Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTVTidakAktifKT" name="jumlah_cctv_tidak_aktif" placeholder="Masukkan jumlah CCTV tidak aktif" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                                <div id="lokasiCCTVTidakAktifWrapperKT" class="hidden md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi CCTV Tidak Aktif</label>
                                    <input type="text" id="lokasiCCTVTidakAktifKT" name="lokasi_cctv_tidak_aktif" placeholder="Lokasi CCTV yang tidak aktif" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                            </div>
                        </div>

                        <!-- TUKS Section -->
                        <div class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-ship mr-2 text-blue-600"></i>TUKS (Terminal Untuk Kepentingan Sendiri)
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Dermaga A -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Dermaga A</h4>
                                    <div class="space-y-2">
                                        <label class="block text-xs font-medium text-gray-600">Status Kegiatan</label>
                                        <select id="dermagaAStatus" name="dermaga_a_status" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ada Kegiatan">Ada Kegiatan</option>
                                            <option value="Nihil">Nihil</option>
                                        </select>
                                        <div id="dermagaAKegiatan" class="hidden">
                                            <label class="block text-xs font-medium text-gray-600">Kegiatan</label>
                                            <input type="text" name="dermaga_a_kegiatan" placeholder="Jelaskan kegiatan yang sedang berlangsung" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                        </div>
                                    </div>
                                </div>

                                <!-- Dermaga B -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Dermaga B</h4>
                                    <div class="space-y-2">
                                        <label class="block text-xs font-medium text-gray-600">Status Kegiatan</label>
                                        <select id="dermagaBStatus" name="dermaga_b_status" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ada Kegiatan">Ada Kegiatan</option>
                                            <option value="Nihil">Nihil</option>
                                        </select>
                                        <div id="dermagaBKegiatan" class="hidden">
                                            <label class="block text-xs font-medium text-gray-600">Kegiatan</label>
                                            <input type="text" name="dermaga_b_kegiatan" placeholder="Jelaskan kegiatan yang sedang berlangsung" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                        </div>
                                    </div>
                                </div>

                                <!-- Dermaga C -->
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Dermaga C</h4>
                                    <div class="space-y-2">
                                        <label class="block text-xs font-medium text-gray-600">Status Kegiatan</label>
                                        <select id="dermagaCStatus" name="dermaga_c_status" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Ada Kegiatan">Ada Kegiatan</option>
                                            <option value="Nihil">Nihil</option>
                                        </select>
                                        <div id="dermagaCKegiatan" class="hidden">
                                            <label class="block text-xs font-medium text-gray-600">Kegiatan</label>
                                            <input type="text" name="dermaga_c_kegiatan" placeholder="Jelaskan kegiatan yang sedang berlangsung" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Briefing Safety atau Arahan (Kuala Tanjung) -->
                        <div id="ktBriefingSection" class="form-group md:col-span-2 hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>Briefing Safety atau Arahan
                            </label>
                            <div class="space-y-2">
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_1_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">1. Selalu Berdoa sebelum memulai pekerjaan, Utamakan Faktor keamanan, dan keselamatan kerja.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_2_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">2. Tingkatkan pengamanan/penjagaan, dan jaga kesehatan personel pada saat bertugas.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_3_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">3. Dalam melaksanakan tugas, saling kerjasama dan kordinasi hal hal yang kurang paham.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_4_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">4. Tingkatkan pengamanan/penjagaan di titik titik tertentu serta pemeriksaan kendaraan keluar masuk di Pos 1 selalu teliti dan selalu humanis.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_5_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">5. Bekerja dengan ikhlas, teliti, peka terhadap sesuatu yang Terjadi, sesuai dengan SOP.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_6_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">6. Laksanakan Tugas dengan penuh Rasa Tanggung jawab, Dan Selalu Tingkatkan Kewaspadaan di areal jaga.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_7_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">7. Lapor cepat temu cepat terhadap perkembangan Situasi yang terjadi di areal kerja.</span>
                                </div>
                                <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                                    <input type="checkbox" name="briefing_8_kt" value="1" class="mr-3 w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                    <span class="text-sm font-medium text-gray-700">8. Selalu bersikap jujur, terbuka dan Loyalitas dalam pelaksanaan tugas.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Lampiran untuk Kuala Tanjung -->
                        <div id="ktLampiranSection" class="form-group md:col-span-2 hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-paperclip mr-2 text-purple-600"></i>Lampiran (opsional)
                            </label>
                            <div class="space-y-4">
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-400 transition-colors">
                                    <input type="file" name="lampiran[]" multiple accept="image/*,.pdf,.doc,.docx" class="hidden" id="ktLampiranInput">
                                    <label for="ktLampiranInput" class="cursor-pointer">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                        <p class="text-lg font-medium text-gray-600 mb-2">Klik untuk memilih file atau drag & drop</p>
                                        <p class="text-sm text-gray-500">Format: JPG, PNG, PDF, DOC, DOCX (maks. 5MB per file)</p>
                                        <p class="text-xs text-gray-400 mt-1">Dapat mengunggah multiple foto</p>
                                    </label>
                                </div>
                                <div id="ktFilePreview" class="hidden">
                                    <p class="text-sm font-medium text-gray-700 mb-2">File yang dipilih:</p>
                                    <div id="ktFileList" class="space-y-2"></div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Field khusus STJ di Pemadam Kebakaran -->
                    <div id="pkExtraFields" class="grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar-day mr-2 text-blue-600"></i>Hari & Tanggal
                            </label>
                            <input type="date" id="hariTanggalPK" name="hari_tanggal" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-stopwatch mr-2 text-blue-600"></i>Waktu Input Laporan
                            </label>
                            <input type="time" id="waktuInputPK" name="waktu_input" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-users mr-2 text-blue-600"></i>Jumlah Personil
                            </label>
                            <input type="number" min="0" id="jumlahPersonilPK" name="jumlah_personil" placeholder="Masukkan jumlah personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-id-badge mr-2 text-blue-600"></i>Keterangan Personil
                            </label>
                            <select id="ketPersonilPK" name="keterangan_personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="Lengkap">Lengkap</option>
                                <option value="Tidak Lengkap">Tidak Lengkap</option>
                            </select>
                        </div>

                        <div id="alasanWrapperPK" class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment-dots mr-2 text-blue-600"></i>Alasan (jika Tidak Lengkap)
                            </label>
                            <input type="text" id="alasanPersonilPK" name="alasan_personil" placeholder="Tulis alasan ketidaklengkapan personil" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-shield-alt mr-2 text-blue-600"></i>Situasi
                            </label>
                            <select id="situasiPK" name="situasi_pk" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">-- Pilih Situasi --</option>
                                <option value="Aman">Aman</option>
                                <option value="Tidak Aman">Tidak Aman</option>
                            </select>
                        </div>

                        <div class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-star mr-2 text-blue-600"></i>Hal Menonjol
                            </label>
                            <textarea id="halMenonjolPK" name="hal_menonjol_pk" rows="5" placeholder="Jelaskan hal-hal menonjol yang terjadi..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"></textarea>
                        </div>

                        <!-- CCTV Section untuk Pemadam Kebakaran -->
                        <div class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-video mr-2 text-blue-600"></i>CCTV
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTVPK" name="jumlah_cctv" placeholder="Masukkan jumlah CCTV aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah CCTV Tidak Aktif</label>
                                    <input type="number" min="0" id="jumlahCCTVTidakAktifPK" name="jumlah_cctv_tidak_aktif" placeholder="Masukkan jumlah CCTV tidak aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                                <div id="lokasiCCTVTidakAktifWrapperPK" class="hidden md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi CCTV Tidak Aktif</label>
                                    <input type="text" id="lokasiCCTVTidakAktifPK" name="lokasi_cctv_tidak_aktif" placeholder="Lokasi CCTV yang tidak aktif" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                            </div>
                        </div>

                        <!-- Loker Perlengkapan Pemadam -->
                        <div class="form-group md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-toolbox mr-2 text-blue-600"></i>Loker Perlengkapan Pemadam
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="text-sm font-semibold mb-2">Tanjung Gading</div>
                                    <select id="lokerTGStatus" name="loker_tg_status" class="w-full px-3 py-2 border border-gray-300 rounded">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Ready for Use">Ready for Use</option>
                                        <option value="Rusak">Rusak</option>
                                    </select>
                                    <div id="lokerTGKendalaWrap" class="mt-2 hidden">
                                        <input type="text" name="loker_tg_kendala" placeholder="Kendala di TG" class="w-full px-3 py-2 border border-gray-300 rounded">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="text-sm font-semibold mb-2">Kuala Tanjung</div>
                                    <select id="lokerKTStatus" name="loker_kt_status" class="w-full px-3 py-2 border border-gray-300 rounded">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Ready for Use">Ready for Use</option>
                                        <option value="Rusak">Rusak</option>
                                    </select>
                                    <div id="lokerKTKendalaWrap" class="mt-2 hidden">
                                        <input type="text" name="loker_kt_kendala" placeholder="Kendala di KT" class="w-full px-3 py-2 border border-gray-300 rounded">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="text-sm font-semibold mb-2">Stasiun Pemadam</div>
                                    <select id="lokerStasiunStatus" name="loker_stasiun_status" class="w-full px-3 py-2 border border-gray-300 rounded">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Ready for Use">Ready for Use</option>
                                        <option value="Rusak">Rusak</option>
                                    </select>
                                    <div id="lokerStasiunKendalaWrap" class="mt-2 hidden">
                                        <input type="text" name="loker_stasiun_kendala" placeholder="Kendala di Stasiun" class="w-full px-3 py-2 border border-gray-300 rounded">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-3">
                                    <div class="text-sm font-semibold mb-2">Seluruh Mobil Damkar</div>
                                    <select id="lokerMobilStatus" name="loker_mobil_status" class="w-full px-3 py-2 border border-gray-300 rounded">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Ready for Use">Ready for Use</option>
                                        <option value="Rusak">Rusak</option>
                                    </select>
                                    <div id="lokerMobilKendalaWrap" class="mt-2 hidden">
                                        <input type="text" name="loker_mobil_kendala" placeholder="Kendala di Mobil Damkar" class="w-full px-3 py-2 border border-gray-300 rounded">
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Lampiran untuk Pemadam Kebakaran -->
                        <div id="pkLampiranSection" class="form-group md:col-span-2 hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-paperclip mr-2 text-purple-600"></i>Lampiran (opsional)
                            </label>
                            <div class="space-y-4">
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-400 transition-colors">
                                    <input type="file" name="lampiran[]" multiple accept="image/*,.pdf,.doc,.docx" class="hidden" id="pkLampiranInput">
                                    <label for="pkLampiranInput" class="cursor-pointer">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                        <p class="text-lg font-medium text-gray-600 mb-2">Klik untuk memilih file atau drag & drop</p>
                                        <p class="text-sm text-gray-500">Format: JPG, PNG, PDF, DOC, DOCX (maks. 5MB per file)</p>
                                        <p class="text-xs text-gray-400 mt-1">Dapat mengunggah multiple foto</p>
                                    </label>
                                </div>
                                <div id="pkFilePreview" class="hidden">
                                    <p class="text-sm font-medium text-gray-700 mb-2">File yang dipilih:</p>
                                    <div id="pkFileList" class="space-y-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-between items-center pt-8 pb-6 border-t border-gray-200 mt-8 px-4">
                        <a href="{{ route('superadmin.dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Dashboard
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Laporan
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
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.1);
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
    <script>
        (function() {
            const jenis = document.getElementById('jenisSelect');
            const lokasi = document.getElementById('lokasiSelect');
            const extra = document.getElementById('tgExtraFields');
            const alasanWrap = document.getElementById('alasanWrapper');
            const requiredToggle = (el, on) => { if (!el) return; if (on) el.setAttribute('required','required'); else el.removeAttribute('required'); };

            function refreshExtra() {
                const showTG = jenis && jenis.value === 'Surat Terima Jaga' && lokasi && lokasi.value === 'Tanjung Gading';
                const showKT = jenis && jenis.value === 'Surat Terima Jaga' && lokasi && lokasi.value === 'Kuala Tanjung';
                const showPK = jenis && jenis.value === 'Surat Terima Jaga' && lokasi && lokasi.value === 'Pemadam Kebakaran';
                const showKej = jenis && jenis.value === 'Kejadian' && lokasi && (lokasi.value === 'Tanjung Gading' || lokasi.value === 'Kuala Tanjung');
                
                const tgExtraFields = document.getElementById('tgExtraFields');
                const ktExtraFields = document.getElementById('ktExtraFields');
                const pkExtraFields = document.getElementById('pkExtraFields');
                const kejadianFields = document.getElementById('kejadianFields');
                const briefing = document.getElementById('briefingSection');
                const ktBriefing = document.getElementById('ktBriefingSection');
                const tgLampiran = document.getElementById('tgLampiranSection');
                const ktLampiran = document.getElementById('ktLampiranSection');
                const pkLampiran = document.getElementById('pkLampiranSection');
                
                if (tgExtraFields) {
                    tgExtraFields.classList.toggle('hidden', !showTG);
                    console.log('Tanjung Gading extra fields visible:', !showTG, 'classList:', tgExtraFields.classList.toString());
                }
                if (ktExtraFields) ktExtraFields.classList.toggle('hidden', !showKT);
                if (pkExtraFields) pkExtraFields.classList.toggle('hidden', !showPK);
                if (kejadianFields) kejadianFields.classList.toggle('hidden', !showKej);

                // Hide/disable Pemadam Kebakaran untuk jenis Kejadian
                const pkOption = lokasi?.querySelector('option[value="Pemadam Kebakaran"]');
                if (pkOption) {
                    if (jenis && jenis.value === 'Kejadian') {
                        pkOption.setAttribute('disabled','disabled');
                        pkOption.classList.add('hidden');
                        if (lokasi.value === 'Pemadam Kebakaran') {
                            lokasi.value = 'Kuala Tanjung';
                        }
                    } else {
                        pkOption.removeAttribute('disabled');
                        pkOption.classList.remove('hidden');
                    }
                }
                if (briefing) briefing.classList.toggle('hidden', !showTG);
                if (ktBriefing) ktBriefing.classList.toggle('hidden', !showKT);
                
                // Lampiran tampil untuk semua lokasi STJ
                if (tgLampiran) tgLampiran.classList.toggle('hidden', !showTG);
                if (ktLampiran) ktLampiran.classList.toggle('hidden', !showKT);
                if (pkLampiran) pkLampiran.classList.toggle('hidden', !showPK);
                
                // Required attributes untuk Tanjung Gading
                const hari = document.getElementById('hariTanggal');
                const waktu = document.getElementById('waktuInput');
                const jumlah = document.getElementById('jumlahPersonil');
                const ketSel = document.getElementById('ketPersonil');
                requiredToggle(hari, showTG);
                requiredToggle(waktu, showTG);
                requiredToggle(jumlah, showTG);
                requiredToggle(ketSel, showTG);
                
                // Required attributes untuk Kuala Tanjung
                const hariKT = document.getElementById('hariTanggalKT');
                const waktuKT = document.getElementById('waktuInputKT');
                const jumlahKT = document.getElementById('jumlahPersonilKT');
                const ketSelKT = document.getElementById('ketPersonilKT');
                requiredToggle(hariKT, showKT);
                requiredToggle(waktuKT, showKT);
                requiredToggle(jumlahKT, showKT);
                requiredToggle(ketSelKT, showKT);
                
                // Required attributes untuk Pemadam Kebakaran
                const hariPK = document.getElementById('hariTanggalPK');
                const waktuPK = document.getElementById('waktuInputPK');
                const jumlahPK = document.getElementById('jumlahPersonilPK');
                const ketSelPK = document.getElementById('ketPersonilPK');
                requiredToggle(hariPK, showPK);
                requiredToggle(waktuPK, showPK);
                requiredToggle(jumlahPK, showPK);
                requiredToggle(ketSelPK, showPK);
                
                refreshAlasan();
            }

            function refreshAlasan() {
                // Alasan untuk Tanjung Gading
                const need = (document.getElementById('ketPersonil')?.value === 'Tidak Lengkap');
                const alasanWrap = document.getElementById('alasanWrapper');
                console.log('Tanjung Gading - need:', need, 'alasanWrap:', alasanWrap);
                if (alasanWrap) {
                    if (need) {
                        alasanWrap.style.display = 'block';
                    } else {
                        alasanWrap.style.display = 'none';
                    }
                    console.log('Tanjung Gading - display:', alasanWrap.style.display);
                }
                const alasan = document.getElementById('alasanPersonil');
                requiredToggle(alasan, need);
                
                // Alasan untuk Kuala Tanjung
                const ketPersonilKT = document.getElementById('ketPersonilKT');
                const needKT = (ketPersonilKT?.value === 'Tidak Lengkap');
                const alasanWrapKT = document.getElementById('alasanWrapperKT');
                console.log('Kuala Tanjung - ketPersonilKT element:', ketPersonilKT);
                console.log('Kuala Tanjung - ketPersonilKT value:', ketPersonilKT?.value);
                console.log('Kuala Tanjung - needKT:', needKT, 'alasanWrapKT:', alasanWrapKT);
                if (alasanWrapKT) {
                    if (needKT) {
                        alasanWrapKT.style.display = 'block';
                        console.log('Kuala Tanjung - showing alasan field');
                    } else {
                        alasanWrapKT.style.display = 'none';
                        console.log('Kuala Tanjung - hiding alasan field');
                    }
                    console.log('Kuala Tanjung - display:', alasanWrapKT.style.display);
                } else {
                    console.log('Kuala Tanjung - alasanWrapKT element not found!');
                }
                const alasanKT = document.getElementById('alasanPersonilKT');
                requiredToggle(alasanKT, needKT);
                
                // Alasan untuk Pemadam Kebakaran
                const needPK = (document.getElementById('ketPersonilPK')?.value === 'Tidak Lengkap');
                const alasanWrapPK = document.getElementById('alasanWrapperPK');
                if (alasanWrapPK) {
                    if (needPK) {
                        alasanWrapPK.style.display = 'block';
                    } else {
                        alasanWrapPK.style.display = 'none';
                    }
                }
                const alasanPK = document.getElementById('alasanPersonilPK');
                requiredToggle(alasanPK, needPK);
            }

            function refreshSituasiAll() {
                const valMain = document.getElementById('situasi')?.value;
                const valKT = document.getElementById('situasiKT')?.value;
                const valPK = document.getElementById('situasiPK')?.value;

                const needMain = (valMain === 'Tidak Aman');
                const needKT = (valKT === 'Tidak Aman');
                const needPK = (valPK === 'Tidak Aman');

                const situasiWrap = document.getElementById('situasiWrapper');
                if (situasiWrap) situasiWrap.classList.toggle('hidden', !needMain);
                const penjelasan = document.getElementById('penjelasanSituasi');
                if (penjelasan) requiredToggle(penjelasan, needMain);

                const situasiWrapKT = document.getElementById('situasiWrapperKT');
                if (situasiWrapKT) situasiWrapKT.classList.toggle('hidden', !needKT);
                const penjelasanKT = document.getElementById('penjelasanSituasiKT');
                if (penjelasanKT) requiredToggle(penjelasanKT, needKT);

                const situasiWrapPK = document.getElementById('situasiWrapperPK');
                if (situasiWrapPK) situasiWrapPK.classList.toggle('hidden', !needPK);
                const penjelasanPK = document.getElementById('penjelasanSituasiPK');
                if (penjelasanPK) requiredToggle(penjelasanPK, needPK);
            }

            function refreshCCTV() {
                const jumlahCCTVTidakAktif = document.getElementById('jumlahCCTVTidakAktif');
                const lokasiCCTVTidakAktifWrapper = document.getElementById('lokasiCCTVTidakAktifWrapper');
                
                const hasTidakAktif = jumlahCCTVTidakAktif?.value > 0;
                
                // Show/hide lokasi CCTV tidak aktif berdasarkan jumlah
                if (lokasiCCTVTidakAktifWrapper) {
                    lokasiCCTVTidakAktifWrapper.classList.toggle('hidden', !hasTidakAktif);
                }
                
                // Toggle required attributes
                const lokasiCCTVTidakAktif = document.getElementById('lokasiCCTVTidakAktif');
                requiredToggle(lokasiCCTVTidakAktif, hasTidakAktif);
            }

            // Initialize alasan fields as hidden
            const alasanWrap = document.getElementById('alasanWrapper');
            const alasanWrapKT = document.getElementById('alasanWrapperKT');
            const alasanWrapPK = document.getElementById('alasanWrapperPK');
            console.log('Initializing alasan fields:', {alasanWrap, alasanWrapKT, alasanWrapPK});
            if (alasanWrap) {
                alasanWrap.style.display = 'none';
                console.log('Tanjung Gading alasan hidden');
            }
            if (alasanWrapKT) {
                alasanWrapKT.style.display = 'none';
                console.log('Kuala Tanjung alasan hidden');
            }
            if (alasanWrapPK) {
                alasanWrapPK.style.display = 'none';
                console.log('Pemadam Kebakaran alasan hidden');
            }

            jenis?.addEventListener('change', refreshExtra);
            lokasi?.addEventListener('change', refreshExtra);
            const ketPersonil = document.getElementById('ketPersonil');
            const ketPersonilKT = document.getElementById('ketPersonilKT');
            const ketPersonilPK = document.getElementById('ketPersonilPK');
            
            console.log('Setting up event listeners:', {ketPersonil, ketPersonilKT, ketPersonilPK});
            
            if (ketPersonil) {
                ketPersonil.addEventListener('change', refreshAlasan);
                console.log('Tanjung Gading event listener added');
            }
            if (ketPersonilKT) {
                ketPersonilKT.addEventListener('change', refreshAlasan);
                console.log('Kuala Tanjung event listener added');
            }
            if (ketPersonilPK) {
                ketPersonilPK.addEventListener('change', refreshAlasan);
                console.log('Pemadam Kebakaran event listener added');
            }
            document.getElementById('situasi')?.addEventListener('change', refreshSituasiAll);
            document.getElementById('situasiKT')?.addEventListener('change', refreshSituasiAll);
            document.getElementById('situasiPK')?.addEventListener('change', refreshSituasiAll);
            document.getElementById('jumlahCCTVTidakAktif')?.addEventListener('input', refreshCCTV);
            // Loker Pemadam (PK)
            function bindLokerToggle(idStatus, wrapId) {
                const el = document.getElementById(idStatus);
                const wrap = document.getElementById(wrapId);
                if (!el || !wrap) return;
                const toggle = () => wrap.classList.toggle('hidden', el.value !== 'Rusak');
                el.addEventListener('change', toggle);
                toggle();
            }
            bindLokerToggle('lokerTGStatus', 'lokerTGKendalaWrap');
            bindLokerToggle('lokerKTStatus', 'lokerKTKendalaWrap');
            bindLokerToggle('lokerStasiunStatus', 'lokerStasiunKendalaWrap');
            bindLokerToggle('lokerMobilStatus', 'lokerMobilKendalaWrap');
            // CCTV untuk Kuala Tanjung
            document.getElementById('jumlahCCTVTidakAktifKT')?.addEventListener('input', function() {
                const lokasiCCTVTidakAktifWrapper = document.getElementById('lokasiCCTVTidakAktifWrapperKT');
                const hasTidakAktif = this.value > 0;
                
                if (lokasiCCTVTidakAktifWrapper) {
                    lokasiCCTVTidakAktifWrapper.classList.toggle('hidden', !hasTidakAktif);
                }
                
                const lokasiCCTVTidakAktif = document.getElementById('lokasiCCTVTidakAktifKT');
                requiredToggle(lokasiCCTVTidakAktif, hasTidakAktif);
            });
            
            // CCTV PK
            document.getElementById('jumlahCCTVTidakAktifPK')?.addEventListener('input', function() {
                const lokasiCCTVTidakAktifWrapper = document.getElementById('lokasiCCTVTidakAktifWrapperPK');
                const hasTidakAktif = this.value > 0;
                
                if (lokasiCCTVTidakAktifWrapper) {
                    lokasiCCTVTidakAktifWrapper.classList.toggle('hidden', !hasTidakAktif);
                }
                
                const lokasiCCTVTidakAktif = document.getElementById('lokasiCCTVTidakAktifPK');
                requiredToggle(lokasiCCTVTidakAktif, hasTidakAktif);
            });
            
            // TUKS Dermaga handlers
            document.getElementById('dermagaAStatus')?.addEventListener('change', function() {
                const kegiatan = document.getElementById('dermagaAKegiatan');
                if (kegiatan) kegiatan.classList.toggle('hidden', this.value !== 'Ada Kegiatan');
            });
            
            document.getElementById('dermagaBStatus')?.addEventListener('change', function() {
                const kegiatan = document.getElementById('dermagaBKegiatan');
                if (kegiatan) kegiatan.classList.toggle('hidden', this.value !== 'Ada Kegiatan');
            });
            
            document.getElementById('dermagaCStatus')?.addEventListener('change', function() {
                const kegiatan = document.getElementById('dermagaCKegiatan');
                if (kegiatan) kegiatan.classList.toggle('hidden', this.value !== 'Ada Kegiatan');
            });
            
            // CCTV untuk Kuala Tanjung
            document.getElementById('statusCCTVKT')?.addEventListener('change', function() {
                const jumlahCCTVWrapper = document.getElementById('jumlahCCTVWrapperKT');
                const jumlahCCTVTidakAktifWrapper = document.getElementById('jumlahCCTVTidakAktifWrapperKT');
                const lokasiCCTVTidakAktifWrapper = document.getElementById('lokasiCCTVTidakAktifWrapperKT');
                
                const isAktif = (this.value === 'Aktif');
                const isTidakAktif = (this.value === 'Tidak Aktif');
                
                if (jumlahCCTVWrapper) jumlahCCTVWrapper.classList.toggle('hidden', !isAktif);
                if (jumlahCCTVTidakAktifWrapper) jumlahCCTVTidakAktifWrapper.classList.toggle('hidden', !isTidakAktif);
                if (lokasiCCTVTidakAktifWrapper) lokasiCCTVTidakAktifWrapper.classList.toggle('hidden', !isTidakAktif);
            });
            
            refreshExtra();
            refreshCCTV();
            refreshSituasiAll();
            
            // File preview handlers
            setupFilePreview('tgLampiranInput', 'tgFilePreview', 'tgFileList');
            setupFilePreview('ktLampiranInput', 'ktFilePreview', 'ktFileList');
            setupFilePreview('pkLampiranInput', 'pkFilePreview', 'pkFileList');
        })();
        
        function setupFilePreview(inputId, previewId, listId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const list = document.getElementById(listId);
            
            if (!input || !preview || !list) return;
            
            input.addEventListener('change', function(e) {
                const files = Array.from(e.target.files);
                
                if (files.length > 0) {
                    preview.classList.remove('hidden');
                    list.innerHTML = '';
                    
                    files.forEach((file, index) => {
                        const fileItem = document.createElement('div');
                        fileItem.className = 'flex items-center justify-between p-2 bg-gray-50 rounded border';
                        fileItem.innerHTML = `
                            <div class="flex items-center">
                                <i class="fas fa-file mr-2 text-purple-500"></i>
                                <span class="text-sm text-gray-700">${file.name}</span>
                                <span class="text-xs text-gray-500 ml-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                            </div>
                            <button type="button" onclick="removeFile('${inputId}', ${index})" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        list.appendChild(fileItem);
                    });
                } else {
                    preview.classList.add('hidden');
                }
            });
        }
        
        function removeFile(inputId, index) {
            const input = document.getElementById(inputId);
            const dt = new DataTransfer();
            const files = Array.from(input.files);
            
            files.forEach((file, i) => {
                if (i !== index) {
                    dt.items.add(file);
                }
            });
            
            input.files = dt.files;
            input.dispatchEvent(new Event('change'));
        }
        
        // Debug form submission
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reportForm');
            const submitButton = form.querySelector('button[type="submit"]');
            
            console.log('Form element:', form);
            console.log('Submit button:', submitButton);
            
            // Add click event listener to submit button
            if (submitButton) {
                submitButton.addEventListener('click', function(e) {
                    console.log('Submit button clicked!');
                    console.log('Form valid:', form.checkValidity());
                    
                    // Check for required fields
                    const requiredFields = form.querySelectorAll('[required]');
                    console.log('Required fields count:', requiredFields.length);
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            console.log('Empty required field:', field.name, field.id, 'value:', field.value);
                            field.style.borderColor = 'red';
                            field.focus();
                        } else {
                            field.style.borderColor = '';
                        }
                    });
                });
            }
            
            // Add form submit event listener
            form.addEventListener('submit', function(e) {
                console.log('Form submit event triggered!');
                console.log('Form action:', form.action);
                console.log('Form method:', form.method);
                
                // Debug: Check all form fields
                const allInputs = form.querySelectorAll('input, select, textarea');
                console.log('Total form fields:', allInputs.length);
                
                // Debug: Check Tanjung Gading specific fields
                const tgFields = [
                    'hariTanggal', 'waktuInput', 'jumlahPersonil', 'ketPersonil', 'alasanPersonil',
                    'teamPenyerah', 'namaPenyerah', 'teamPenerima', 'namaPenerima',
                    'situasi', 'cuaca', 'halMenonjol', 'penjelasanSituasi',
                    'jumlahCCTV', 'jumlahCCTVTidakAktif', 'lokasiCCTVTidakAktif',
                    'isoman', 'rawatInap', 'dokterJaga'
                ];
                
                // Debug: Check if Tanjung Gading extra fields are visible
                const tgExtraFields = document.getElementById('tgExtraFields');
                console.log('Tanjung Gading extra fields element:', tgExtraFields);
                console.log('Tanjung Gading extra fields visible:', tgExtraFields ? !tgExtraFields.classList.contains('hidden') : 'NOT FOUND');
                
                tgFields.forEach(fieldName => {
                    const field = document.getElementById(fieldName);
                    if (field) {
                        const isVisible = !field.closest('.hidden') && field.offsetParent !== null;
                        console.log(`Field ${fieldName}:`, field.value, 'visible:', isVisible, 'hidden class:', field.closest('.hidden') !== null);
                    } else {
                        console.log(`Field ${fieldName}: NOT FOUND`);
                    }
                });
                
                // Check if form is valid
                if (!form.checkValidity()) {
                    console.log('Form is not valid!');
                    e.preventDefault();
                    return false;
                }
                
                console.log('Form is valid, submitting...');
            });
        });
    </script>
</body>
</html>