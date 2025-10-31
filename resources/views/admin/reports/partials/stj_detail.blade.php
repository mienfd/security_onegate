@php
    // Helper: safe check - lebih robust
    $has = fn($v) => isset($v) && $v !== '' && $v !== null && $v !== '0' && $v !== 0;
    $val = fn($v, $fallback = '') => ($v === 0 || $v === '0' || $has($v)) ? $v : $fallback;
    
    // Debug helper untuk melihat semua field yang ada
    $debug = fn($v, $name) => \Log::info("Field $name: " . json_encode($v));
    
@endphp

@if($report->jenis === 'Surat Terima Jaga')
    {{-- Tanjung Gading --}}
    @if($report->lokasi === 'Tanjung Gading')
        <div class="mt-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-clipboard-list mr-2 text-green-600"></i>Detail Surat Terima Jaga - Tanjung Gading
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Laporan - selalu tampilkan --}}
                <div class="flex items-center">
                    <i class="fas fa-file-alt text-green-600 mr-3 w-5"></i>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Judul Laporan</label>
                        <p class="text-gray-900">{{ $report->judul ?? 'Laporan Surat Terima Jaga' }}</p>
                    </div>
                </div>


                {{-- Hari & Tanggal - selalu tampilkan --}}
                <div class="flex items-center">
                    <i class="fas fa-calendar-day text-green-600 mr-3 w-5"></i>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Hari & Tanggal</label>
                        <p class="text-gray-900">{{ $report->hari_tanggal ? \Carbon\Carbon::parse($report->hari_tanggal)->format('d/m/Y') : '-' }}</p>
                    </div>
                </div>

                {{-- Waktu Input Laporan - selalu tampilkan --}}
                <div class="flex items-center">
                    <i class="fas fa-clock text-green-600 mr-3 w-5"></i>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Waktu Input Laporan</label>
                        <p class="text-gray-900">{{ $val($report->waktu_input) }}</p>
                    </div>
                </div>

                {{-- Jumlah Personil - selalu tampilkan --}}
                <div class="flex items-center">
                    <i class="fas fa-users text-green-600 mr-3 w-5"></i>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Jumlah Personil</label>
                        <p class="text-gray-900">{{ $has($report->jumlah_personil) ? $report->jumlah_personil . ' orang' : '' }}</p>
                    </div>
                </div>

                {{-- Keterangan Personil - selalu tampilkan --}}
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-600 mr-3 w-5"></i>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Keterangan Personil</label>
                        <p class="text-gray-900">{{ $val($report->keterangan_personil) }}</p>
                    </div>
                </div>
            </div>

            {{-- Alasan Personil - selalu tampilkan jika ada --}}
            @if($report->alasan_personil)
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-600">Alasan Personil Tidak Lengkap</label>
                <p class="text-gray-900 bg-yellow-50 p-3 rounded-lg">{{ $report->alasan_personil }}</p>
            </div>
            @endif

            {{-- Informasi Team - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Informasi Team</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center">
                        <i class="fas fa-handshake text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Team Penyerah Tugas</label>
                            <p class="text-gray-900">{{ $val($report->team_penyerah) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Nama Penyerah Tugas</label>
                            <p class="text-gray-900">{{ $val($report->nama_penyerah) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-handshake text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Team Penerima Tugas</label>
                            <p class="text-gray-900">{{ $val($report->team_penerima) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Nama Penerima Tugas</label>
                            <p class="text-gray-900">{{ $val($report->nama_penerima) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kondisi Lapangan - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Kondisi Lapangan</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center">
                        <i class="fas fa-shield-alt text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Situasi</label>
                            <p class="text-gray-900">{{ $val($report->situasi) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-cloud text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Cuaca</label>
                            <p class="text-gray-900">{{ $val($report->cuaca) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Penjelasan Situasi - tampilkan jika ada --}}
            @if($report->penjelasan_situasi)
            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>Penjelasan Situasi
                </label>
                <div class="bg-red-50 rounded-lg p-4">
                    <p class="text-gray-900 whitespace-pre-wrap">{{ $report->penjelasan_situasi }}</p>
                </div>
            </div>
            @endif

            {{-- Hal Menonjol - tampilkan jika ada data --}}
            @if($report->hal_menonjol && trim($report->hal_menonjol) !== '')
            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    <i class="fas fa-star mr-2 text-green-600"></i>Hal Menonjol
                </label>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-900 whitespace-pre-wrap">{{ $report->hal_menonjol }}</p>
                </div>
            </div>
            @endif

            {{-- Informasi CCTV - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Informasi CCTV</h5>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex items-center">
                        <i class="fas fa-video text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">CCTV Aktif</label>
                            <p class="text-gray-900">{{ $has($report->jumlah_cctv) ? $report->jumlah_cctv . ' unit' : '' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-video-slash text-red-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">CCTV Tidak Aktif</label>
                            <p class="text-gray-900">{{ $has($report->jumlah_cctv_tidak_aktif) ? $report->jumlah_cctv_tidak_aktif . ' unit' : '' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-orange-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Lokasi CCTV Tidak Aktif</label>
                            <p class="text-gray-900">{{ $val($report->lokasi_cctv_tidak_aktif) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Kesehatan - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Informasi Kesehatan</h5>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex items-center">
                        <i class="fas fa-home text-blue-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">ISOMAN</label>
                            <p class="text-gray-900">{{ $val($report->isoman) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-hospital text-red-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Rawat Inap</label>
                            <p class="text-gray-900">{{ $val($report->rawat_inap) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user-md text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Dokter Jaga</label>
                            <p class="text-gray-900">{{ $val($report->dokter_jaga) }}</p>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Pejabat Pimpinan PT INALUM - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Pejabat Pimpinan PT INALUM</h5>
                <div class="border border-gray-300 rounded-lg divide-y divide-gray-200">
                        @php
                            $dirut = ($report->dirut_status ?? null) === 'Tidak Ada di Tempat' ? 'Tidak di Tempat' : ($report->dirut_status ?? null);
                            $dirOps = ($report->dir_ops_status ?? null) === 'Tidak Ada di Tempat' ? 'Tidak di Tempat' : ($report->dir_ops_status ?? null);
                            $dirHucab = ($report->dir_hucab_status ?? null) === 'Tidak Ada di Tempat' ? 'Tidak di Tempat' : ($report->dir_hucab_status ?? null);
                            $dirPeng = ($report->dir_pengembangan_status ?? null) === 'Tidak Ada di Tempat' ? 'Tidak di Tempat' : ($report->dir_pengembangan_status ?? null);
                            $dirKeu = ($report->dir_keuangan_status ?? null) === 'Tidak Ada di Tempat' ? 'Tidak di Tempat' : ($report->dir_keuangan_status ?? null);
                        @endphp
                        <div class="flex items-center justify-between p-3 bg-white">
                            <span class="text-sm font-medium text-gray-700">Dirut PT INALUM Ibu MELATI SARNITA</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dirut === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $dirut ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white">
                            <span class="text-sm font-medium text-gray-700">Dir Ops PT INALUM Bapak IVAN ERMISYAM</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dirOps === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $dirOps ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white">
                            <span class="text-sm font-medium text-gray-700">Dir Hucab Bapak BENNY ALEXANDER FD. WIHOHO</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dirHucab === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $dirHucab ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white">
                            <span class="text-sm font-medium text-gray-700">Dir Pengembangan Bapak ARIF HAENDRA</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dirPeng === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $dirPeng ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white">
                            <span class="text-sm font-medium text-gray-700">Dir Keuangan Bapak KEN PERMANA</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dirKeu === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $dirKeu ?? '-' }}</span>
                        </div>
                    </div>
                </div>

            {{-- TUKS (Terminal Untuk Kepentingan Sendiri) - selalu tampilkan --}}
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">TUKS (Terminal Untuk Kepentingan Sendiri)</h5>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h6 class="text-sm font-semibold text-gray-700 mb-2">Dermaga A</h6>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">Status Kegiatan</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $report->dermaga_a_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_a_status ?? '-' }}</span>
                            </div>
                            @if($report->dermaga_a_kegiatan)
                                <div class="text-xs text-gray-600">
                                    <span class="font-medium">Kegiatan:</span> {{ $report->dermaga_a_kegiatan }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h6 class="text-sm font-semibold text-gray-700 mb-2">Dermaga B</h6>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">Status Kegiatan</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $report->dermaga_b_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_b_status ?? '-' }}</span>
                            </div>
                            @if($report->dermaga_b_kegiatan)
                                <div class="text-xs text-gray-600">
                                    <span class="font-medium">Kegiatan:</span> {{ $report->dermaga_b_kegiatan }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h6 class="text-sm font-semibold text-gray-700 mb-2">Dermaga C</h6>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">Status Kegiatan</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $report->dermaga_c_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_c_status ?? '-' }}</span>
                            </div>
                            @if($report->dermaga_c_kegiatan)
                                <div class="text-xs text-gray-600">
                                    <span class="font-medium">Kegiatan:</span> {{ $report->dermaga_c_kegiatan }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Briefing Safety atau Arahan - selalu tampilkan --}}
                <div class="mt-6">
                    <h5 class="text-md font-semibold text-gray-700 mb-3">Briefing Safety atau Arahan</h5>
                <div class="space-y-3">
                        @php
                            $briefingTexts = [
                                1 => 'Selalu Berdoa sebelum memulai pekerjaan, Utamakan Faktor keamanan, dan keselamatan kerja.',
                                2 => 'Tingkatkan pengamanan/penjagaan, dan jaga kesehatan personel pada saat bertugas.',
                                3 => 'Dalam melaksanakan tugas, saling kerjasama dan kordinasi hal hal yang kurang paham.',
                                4 => 'Tingkatkan pengamanan/penjagaan di titik titik tertentu serta pemeriksaan kendaraan keluar masuk di Pos 1 selalu teliti dan selalu humanis.',
                                5 => 'Bekerja dengan ikhlas, teliti, peka terhadap sesuatu yang Terjadi, sesuai dengan SOP.',
                                6 => 'Laksanakan Tugas dengan penuh Rasa Tanggung jawab, Dan Selalu Tingkatkan Kewaspadaan di areal jaga.',
                                7 => 'Lapor cepat temu cepat terhadap perkembangan Situasi yang terjadi di areal kerja.',
                                8 => 'Selalu bersikap jujur, terbuka dan Loyalitas dalam pelaksanaan tugas.',
                            ];
                        @endphp
                        @foreach(range(1,8) as $i)
                            @php $key = 'briefing_' . $i; @endphp
                                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">{{ $i }}. {{ $briefingTexts[$i] }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->$key ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $report->$key ? 'Sudah' : 'Belum' }}
                            </span>
                                </div>
                        @endforeach
                    </div>
                </div>

            {{-- Lampiran - selalu tampilkan --}}
                <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">Lampiran</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @if($report->lampiran && is_array($report->lampiran) && count($report->lampiran) > 0)
                        @foreach($report->lampiran as $file)
                            <div class="flex items-center justify-between bg-white border border-gray-200 p-3 rounded-lg shadow-sm">
                                <div class="flex items-center space-x-3 min-w-0">
                                    <i class="fas fa-paperclip text-gray-500"></i>
                                    <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-800 truncate max-w-[22rem]" title="{{ basename($file) }}">
                                        {{ basename($file) }}
                                    </a>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="px-3 py-1 text-xs rounded bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Lihat
                                    </a>
                                    <a href="{{ url('files/' . urlencode($file)) }}" download class="px-3 py-1 text-xs rounded bg-gray-100 text-gray-700 hover:bg-gray-200">
                                        Download
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="flex items-center justify-center bg-gray-50 p-3 rounded-lg">
                            <span class="text-sm text-gray-500">Tidak ada lampiran</span>
                            </div>
                        @endif
                    </div>
                </div>
        </div>
    @endif

    {{-- Kuala Tanjung --}}
    @if($report->lokasi === 'Kuala Tanjung')
        @include('admin.reports.partials.stj_detail_kt', ['report' => $report])
    @endif

    {{-- Pemadam Kebakaran --}}
    @if($report->lokasi === 'Pemadam Kebakaran')
        @include('admin.reports.partials.stj_detail_pk', ['report' => $report])
    @endif
@endif

@if($report->jenis === 'Kejadian' && in_array($report->lokasi, ['Kuala Tanjung','Tanjung Gading']))
    <div class="mt-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-bolt mr-2 text-red-600"></i>Detail Laporan Kejadian - {{ $report->lokasi }}
        </h4>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <h5 class="text-md font-semibold text-gray-700 mb-3">1. Data Umum Laporan</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Tanggal & Waktu Kejadian</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_tanggal_waktu) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Perihal</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_perihal) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Tempat Kejadian</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_tempat) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Tim Penindak</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_tim_penindak) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Nama Pelapor (Tim, Shift, Nama)</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_nama_pelapor) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Peran/Jabatan Pelapor</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_peran_pelapor) }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-gray-600">Kategori Kejadian</label>
                    <p class="text-gray-900">{{ $val($report->kejadian_kategori) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">2. Data Pelaku</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Nama Pelaku 1</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_nama) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Usia Pelaku</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_usia) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Peran Pelaku</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_peran) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Alamat</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_alamat) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Status</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_status) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Pekerjaan/Instansi</label>
                    <p class="text-gray-900">{{ $val($report->pelaku_1_pekerjaan) }}</p>
                </div>
                @if($has($report->pelaku_2_nama))
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-gray-600">Nama Pelaku 2</label>
                    <p class="text-gray-900">{{ $report->pelaku_2_nama }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">3. Kronologi Kejadian</h5>
            <div class="space-y-2">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Kronologi Singkat</label>
                    <p class="text-gray-900 whitespace-pre-wrap">{{ $val($report->kronologi_singkat) }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Petugas yang Mengamankan</label>
                        <p class="text-gray-900">{{ $val($report->petugas_mengamankan) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600">Tindakan yang Dilakukan</label>
                        <p class="text-gray-900">{{ $val($report->tindakan_dilakukan) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">4. Barang Bukti</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Jenis Barang Bukti</label>
                    <p class="text-gray-900">{{ $val($report->barang_bukti_jenis) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Jumlah</label>
                    <p class="text-gray-900">{{ $val($report->barang_bukti_jumlah) }}</p>
                </div>
            </div>
            @if($has($report->barang_bukti_foto) && is_array($report->barang_bukti_foto))
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-3">
                    @foreach($report->barang_bukti_foto as $file)
                        <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="block">
                            <img src="{{ url('files/' . urlencode($file)) }}" alt="Foto Barang Bukti" class="w-full h-28 object-cover rounded border">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">5. Tindakan & Penyerahan</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Tindakan di TKP</label>
                    <p class="text-gray-900">{{ $val($report->tindakan_tkp) }}</p>
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Penyerahan ke Pihak Berwenang</label>
                    <p class="text-gray-900">{{ $val($report->penyerahan_pihak) }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-gray-600">Pendamping Pemeriksaan</label>
                    <p class="text-gray-900">{{ $val($report->pendamping_pemeriksaan) }}</p>
                </div>
            </div>
        </div>

        @if($has($report->lampiran) && is_array($report->lampiran) && count($report->lampiran) > 0)
            <div class="mt-6">
                <h5 class="text-md font-semibold text-gray-700 mb-3">6. Lampiran</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($report->lampiran as $file)
                        <div class="flex items-center justify-between bg-white border border-gray-200 p-3 rounded-lg shadow-sm">
                            <div class="flex items-center space-x-3 min-w-0">
                                <i class="fas fa-paperclip text-gray-500"></i>
                                <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-800 truncate max-w-[22rem]" title="{{ basename($file) }}">
                                    {{ basename($file) }}
                                </a>
                            </div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="px-3 py-1 text-xs rounded bg-blue-50 text-blue-700 hover:bg-blue-100">Lihat</a>
                                <a href="{{ url('files/' . urlencode($file)) }}" download class="px-3 py-1 text-xs rounded bg-gray-100 text-gray-700 hover:bg-gray-200">Download</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif


