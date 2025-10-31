@php
    $has = fn($v) => isset($v) && $v !== '' && $v !== null;
    $val = fn($v, $fallback = '') => ($v === 0 || $v === '0' || $has($v)) ? $v : $fallback;
@endphp

<div class="mt-6">
    <h4 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-clipboard-list mr-2 text-green-600"></i>Detail Surat Terima Jaga - Kuala Tanjung
    </h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @if($has($report->judul))
            <div class="flex items-center">
                <i class="fas fa-file-alt text-green-600 mr-3 w-5"></i>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Judul Laporan</label>
                    <p class="text-gray-900">{{ $report->judul }}</p>
                </div>
            </div>
        @endif


        @if($has($report->hari_tanggal))
            <div class="flex items-center">
                <i class="fas fa-calendar-day text-green-600 mr-3 w-5"></i>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Hari & Tanggal</label>
                    <p class="text-gray-900">{{ \Carbon\Carbon::parse($report->hari_tanggal)->format('d/m/Y') }}</p>
                </div>
            </div>
        @endif

        @if($has($report->waktu_input))
            <div class="flex items-center">
                <i class="fas fa-clock text-green-600 mr-3 w-5"></i>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Waktu Input Laporan</label>
                    <p class="text-gray-900">{{ $report->waktu_input }}</p>
                </div>
            </div>
        @endif

        @if($has($report->jumlah_personil))
            <div class="flex items-center">
                <i class="fas fa-users text-green-600 mr-3 w-5"></i>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Jumlah Personil</label>
                    <p class="text-gray-900">{{ $report->jumlah_personil }} orang</p>
                </div>
            </div>
        @endif

        @if($has($report->keterangan_personil))
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-3 w-5"></i>
                <div>
                    <label class="text-sm font-semibold text-gray-600">Keterangan Personil</label>
                    <p class="text-gray-900">{{ $report->keterangan_personil }}</p>
                </div>
            </div>
        @endif
    </div>

    @if($has($report->alasan_personil))
        <div class="mt-4">
            <label class="text-sm font-semibold text-gray-600">Alasan Personil Tidak Lengkap</label>
            <p class="text-gray-900 bg-yellow-50 p-3 rounded-lg">{{ $report->alasan_personil }}</p>
        </div>
    @endif

    @if($has($report->team_penyerah) || $has($report->nama_penyerah) || $has($report->team_penerima) || $has($report->nama_penerima))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Informasi Team</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($has($report->team_penyerah))
                    <div class="flex items-center">
                        <i class="fas fa-handshake text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Team Penyerah Tugas</label>
                            <p class="text-gray-900">{{ $report->team_penyerah }}</p>
                        </div>
                    </div>
                @endif
                @if($has($report->nama_penyerah))
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Nama Penyerah Tugas</label>
                            <p class="text-gray-900">{{ $report->nama_penyerah }}</p>
                        </div>
                    </div>
                @endif
                @if($has($report->team_penerima))
                    <div class="flex items-center">
                        <i class="fas fa-handshake text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Team Penerima Tugas</label>
                            <p class="text-gray-900">{{ $report->team_penerima }}</p>
                        </div>
                    </div>
                @endif
                @if($has($report->nama_penerima))
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Nama Penerima Tugas</label>
                            <p class="text-gray-900">{{ $report->nama_penerima }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($has($report->situasi) || $has($report->cuaca))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Kondisi Lapangan</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($has($report->situasi))
                    <div class="flex items-center">
                        <i class="fas fa-shield-alt text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Situasi</label>
                            <p class="text-gray-900">
                                {{ $report->situasi }}
                                @if($report->situasi === 'Tidak Aman' && $has($report->penjelasan_situasi))
                                    <span class="text-red-600 text-sm">({{ $report->penjelasan_situasi }})</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
                @if($has($report->cuaca))
                    <div class="flex items-center">
                        <i class="fas fa-cloud text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Cuaca</label>
                            <p class="text-gray-900">{{ $report->cuaca }}</p>
                        </div>
                    </div>
                @endif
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

    @if($has($report->jumlah_cctv) || $has($report->jumlah_cctv_tidak_aktif) || $has($report->lokasi_cctv_tidak_aktif))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Informasi CCTV</h5>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @if($has($report->jumlah_cctv))
                    <div class="flex items-center">
                        <i class="fas fa-video text-green-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">CCTV Aktif</label>
                            <p class="text-gray-900">{{ $report->jumlah_cctv }} unit</p>
                        </div>
                    </div>
                @endif
                @if($has($report->jumlah_cctv_tidak_aktif))
                    <div class="flex items-center">
                        <i class="fas fa-video-slash text-red-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">CCTV Tidak Aktif</label>
                            <p class="text-gray-900">{{ $report->jumlah_cctv_tidak_aktif }} unit</p>
                        </div>
                    </div>
                @endif
                @if($has($report->lokasi_cctv_tidak_aktif))
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-orange-600 mr-3 w-5"></i>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Lokasi CCTV Tidak Aktif</label>
                            <p class="text-gray-900">{{ $report->lokasi_cctv_tidak_aktif }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($has($report->dermaga_a_status) || $has($report->dermaga_b_status) || $has($report->dermaga_c_status))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">TUKS (Terminal Untuk Kepentingan Sendiri)</h5>
            <div class="space-y-3">
                @if($has($report->dermaga_a_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Dermaga A</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dermaga_a_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_a_status }}</span>
                            @if($report->dermaga_a_status === 'Ada Kegiatan' && $has($report->dermaga_a_kegiatan))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->dermaga_a_kegiatan }})</span>
                            @endif
                        </div>
                    </div>
                @endif
                @if($has($report->dermaga_b_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Dermaga B</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dermaga_b_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_b_status }}</span>
                            @if($report->dermaga_b_status === 'Ada Kegiatan' && $has($report->dermaga_b_kegiatan))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->dermaga_b_kegiatan }})</span>
                            @endif
                        </div>
                    </div>
                @endif
                @if($has($report->dermaga_c_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Dermaga C</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dermaga_c_status === 'Ada Kegiatan' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $report->dermaga_c_status }}</span>
                            @if($report->dermaga_c_status === 'Ada Kegiatan' && $has($report->dermaga_c_kegiatan))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->dermaga_c_kegiatan }})</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif


    @if($has($report->dirut_status) || $has($report->dir_ops_status) || $has($report->dir_hucab_status) || $has($report->dir_pengembangan_status) || $has($report->dir_keuangan_status))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Checklist Pejabat Pimpinan PT INALUM</h5>
            <div class="space-y-3">
                @if($has($report->dirut_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Direktur Utama</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dirut_status === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->dirut_status }}</span>
                    </div>
                @endif
                @if($has($report->dir_ops_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Direktur Operasi</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dir_ops_status === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->dir_ops_status }}</span>
                    </div>
                @endif
                @if($has($report->dir_hucab_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Direktur HUCAB</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dir_hucab_status === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->dir_hucab_status }}</span>
                    </div>
                @endif
                @if($has($report->dir_pengembangan_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Direktur Pengembangan</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dir_pengembangan_status === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->dir_pengembangan_status }}</span>
                    </div>
                @endif
                @if($has($report->dir_keuangan_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Direktur Keuangan</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->dir_keuangan_status === 'Ada di Tempat' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->dir_keuangan_status }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endif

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

    @if($has($report->lampiran) && is_array($report->lampiran) && count($report->lampiran) > 0)
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Lampiran</h5>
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
                                    <a href="{{ url('files/' . urlencode($file)) }}" target="_blank" class="px-3 py-1 text-xs rounded bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Lihat
                                    </a>
                                    <a href="{{ url('files/' . urlencode($file)) }}" download class="px-3 py-1 text-xs rounded bg-gray-100 text-gray-700 hover:bg-gray-200">
                                        Download
                                    </a>
                                </div>
                            </div>
                        @endforeach
            </div>
        </div>
    @endif
</div>


