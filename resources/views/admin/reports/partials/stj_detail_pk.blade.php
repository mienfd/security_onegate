@php
    $has = fn($v) => isset($v) && $v !== '' && $v !== null;
    $val = fn($v, $fallback = '') => ($v === 0 || $v === '0' || $has($v)) ? $v : $fallback;
@endphp

<div class="mt-6">
    <h4 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-clipboard-list mr-2 text-green-600"></i>Detail Surat Terima Jaga - Pemadam Kebakaran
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

    @if($has($report->loker_tg_status) || $has($report->loker_kt_status) || $has($report->loker_stasiun_status) || $has($report->loker_mobil_status))
        <div class="mt-6">
            <h5 class="text-md font-semibold text-gray-700 mb-3">Loker Perlengkapan Pemadam</h5>
            <div class="space-y-3">
                @if($has($report->loker_tg_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Tanjung Gading</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->loker_tg_status === 'Ready for Use' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->loker_tg_status }}</span>
                            @if($report->loker_tg_status === 'Rusak' && $has($report->loker_tg_kendala))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->loker_tg_kendala }})</span>
                            @endif
                        </div>
                    </div>
                @endif
                @if($has($report->loker_kt_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Kuala Tanjung</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->loker_kt_status === 'Ready for Use' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->loker_kt_status }}</span>
                            @if($report->loker_kt_status === 'Rusak' && $has($report->loker_kt_kendala))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->loker_kt_kendala }})</span>
                            @endif
                        </div>
                    </div>
                @endif
                @if($has($report->loker_stasiun_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Stasiun Pemadam</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->loker_stasiun_status === 'Ready for Use' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->loker_stasiun_status }}</span>
                            @if($report->loker_stasiun_status === 'Rusak' && $has($report->loker_stasiun_kendala))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->loker_stasiun_kendala }})</span>
                            @endif
                        </div>
                    </div>
                @endif
                @if($has($report->loker_mobil_status))
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Seluruh Mobil Damkar</span>
                        <div class="flex items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $report->loker_mobil_status === 'Ready for Use' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $report->loker_mobil_status }}</span>
                            @if($report->loker_mobil_status === 'Rusak' && $has($report->loker_mobil_kendala))
                                <span class="ml-2 text-sm text-gray-600">({{ $report->loker_mobil_kendala }})</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif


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


