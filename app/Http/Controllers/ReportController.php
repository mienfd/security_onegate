<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;


class ReportController extends Controller
{
    // Tampilkan semua laporan
    public function index(Request $request)
{
    if (!session('auth')) {
        return redirect()->route('login');
    }
    
    $user = session('user');

    // Daftar status untuk dropdown (satu sumber data)
    $statuses = [
        'pending'  => 'Menunggu',
        'verified' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    // Nonaktifkan mock data sepenuhnya agar daftar bisa benar-benar kosong
    $mockReports = collect();

    // Ambil laporan dari file storage (persistent)
    $reportsFile = storage_path('app/reports.json');
    $reportsData = [];
    
    if (file_exists($reportsFile)) {
        $reportsData = json_decode(file_get_contents($reportsFile), true) ?? [];
    }
    
    $sessionReports = collect($reportsData)->map(function ($report) {
        $computedDescription = $report['deskripsi']
            ?? ($report['penjelasan_situasi'] ?? null)
            ?? ($report['hal_menonjol'] ?? null);
        return (object) [
            'id' => $report['id'],
            'title' => $report['judul'],
            'description' => $computedDescription,
            'status' => $report['status'],
            'created_at' => \Carbon\Carbon::parse($report['created_at']),
            'created_by' => $report['created_by'],
            'location' => $report['lokasi'],
            'priority' => $report['jenis'], // Map 'jenis' to 'priority' for consistency
            'shift' => $report['shift'],
            'judul' => $report['judul'], // Tambahkan ini
            'jenis' => $report['jenis'], // Tambahkan ini
            'tanggal' => $report['tanggal'], // Tambahkan ini
            'lampiran' => $report['lampiran'] ?? null // Tambahkan ini
        ];
    });

    // Gabungkan mock data dan data dari session
    $allReports = $mockReports->merge($sessionReports);

    // Filter berdasarkan role
    if ($user->role === 'user') {
        $reports = $allReports->where('created_by', $user->id);
    } else {
        $reports = $allReports;
    }

    // Filter berdasarkan status jika dipilih
    if ($request->filled('status')) {
        $reports = $reports->where('status', $request->status);
    }

    // Urutkan berdasarkan created_at
    $reports = $reports->sortByDesc('created_at');

    // Pagination - 10 laporan per halaman
    $perPage = 10;
    $currentPage = $request->get('page', 1);
    $offset = ($currentPage - 1) * $perPage;
    
    $paginatedReports = $reports->slice($offset, $perPage);
    $totalReports = $reports->count();
    $totalPages = ceil($totalReports / $perPage);
    
    // Buat pagination data
    $pagination = [
        'current_page' => $currentPage,
        'per_page' => $perPage,
        'total' => $totalReports,
        'last_page' => $totalPages,
        'from' => $offset + 1,
        'to' => min($offset + $perPage, $totalReports),
        'data' => $paginatedReports->values()
    ];

    // Tentukan view sesuai role
    if ($user->role === 'user') {
        return view('reports.index', compact('reports', 'statuses', 'pagination'));
    } elseif ($user->role === 'admin') {
        return view('admin.reports.index', compact('reports', 'statuses', 'pagination'));
    } elseif ($user->role === 'superadmin') {
        return view('superadmin.reports.index', compact('reports', 'statuses', 'pagination'));
    }

    abort(403, 'Role tidak dikenali.');
}


    // Form create laporan
    public function create()
    {
        if (!session('auth')) {
        return redirect()->route('login');
    }
    
    $user = session('user');

        if ($user->role === 'superadmin') {
            return view('superadmin.reports.create');
        } elseif ($user->role === 'admin') {
            return view('admin.reports.create');
        }

        return view('reports.create');
    }

    // Simpan laporan
    public function store(Request $request)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        $request->validate([
            'jenis'     => 'nullable|string|max:100',
            'lokasi'    => 'nullable|string|max:255',
            'lampiran'  => 'nullable|array',
            'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            // Kejadian fields
            'kejadian_tanggal_waktu' => 'nullable|date',
            'kejadian_perihal' => 'nullable|string|max:255',
            'kejadian_tempat' => 'nullable|string|max:255',
            'kejadian_tim_penindak' => 'nullable|string|max:255',
            'kejadian_nama_pelapor' => 'nullable|string|max:255',
            'kejadian_peran_pelapor' => 'nullable|string|max:255',
            'kejadian_kategori' => 'nullable|in:Pencurian,Penyalahgunaan,Narkoba',
            'pelaku_1_nama' => 'nullable|string|max:255',
            'pelaku_1_usia' => 'nullable|integer|min:0',
            'pelaku_1_peran' => 'nullable|string|max:255',
            'pelaku_1_alamat' => 'nullable|string|max:500',
            'pelaku_1_status' => 'nullable|string|max:255',
            'pelaku_1_pekerjaan' => 'nullable|string|max:255',
            'pelaku_2_nama' => 'nullable|string|max:255',
            'kronologi_singkat' => 'nullable|string',
            'petugas_mengamankan' => 'nullable|string|max:255',
            'tindakan_dilakukan' => 'nullable|string|max:500',
            'barang_bukti_jenis' => 'nullable|string|max:255',
            'barang_bukti_jumlah' => 'nullable|integer|min:0',
            'barang_bukti_foto' => 'nullable|array',
            'barang_bukti_foto.*' => 'image|mimes:jpg,jpeg,png|max:5120',
            'tindakan_tkp' => 'nullable|string|max:500',
            'penyerahan_pihak' => 'nullable|string|max:500',
            'pendamping_pemeriksaan' => 'nullable|string|max:255',
            // Field tambahan untuk STJ di Tanjung Gading
            'hari_tanggal'        => 'nullable|date',
            'waktu_input'         => 'nullable|date_format:H:i',
            'jumlah_personil'     => 'nullable|integer|min:0',
            'keterangan_personil' => 'nullable|in:Lengkap,Tidak Lengkap',
            'alasan_personil'     => 'nullable|string|max:500',
            // Field tambahan baru untuk STJ Tanjung Gading
            'team_penyerah'       => 'nullable|in:Team A,Team B,Team C,Team D',
            'nama_penyerah'       => 'nullable|string|max:255',
            'team_penerima'       => 'nullable|in:Team A,Team B,Team C,Team D',
            'nama_penerima'       => 'nullable|string|max:255',
            'situasi'             => 'nullable|in:Aman,Tidak Aman',
            'hal_menonjol'        => 'nullable|string|max:1000',
            'penjelasan_situasi'  => 'nullable|string|max:1000',
            'cuaca'               => 'nullable|in:Cerah,Mendung,Hujan',
               // CCTV
               'jumlah_cctv'         => 'nullable|integer|min:0',
               'jumlah_cctv_tidak_aktif' => 'nullable|integer|min:0',
               'lokasi_cctv_tidak_aktif' => 'nullable|string|max:500',
               // Loker Perlengkapan Pemadam (Pemadam Kebakaran)
               'loker_tg_status' => 'nullable|in:Ready for Use,Rusak',
               'loker_tg_kendala' => 'nullable|string|max:500',
               'loker_kt_status' => 'nullable|in:Ready for Use,Rusak',
               'loker_kt_kendala' => 'nullable|string|max:500',
               'loker_stasiun_status' => 'nullable|in:Ready for Use,Rusak',
               'loker_stasiun_kendala' => 'nullable|string|max:500',
               'loker_mobil_status' => 'nullable|in:Ready for Use,Rusak',
               'loker_mobil_kendala' => 'nullable|string|max:500',
            // Rumah Sakit
            'isoman'              => 'nullable|string|max:500',
            'rawat_inap'          => 'nullable|string|max:500',
            'dokter_jaga'         => 'nullable|string|max:500',
               // Briefing Safety atau Arahan
               'briefing_1'          => 'nullable|boolean',
               'briefing_2'          => 'nullable|boolean',
               'briefing_3'          => 'nullable|boolean',
               'briefing_4'          => 'nullable|boolean',
               'briefing_5'          => 'nullable|boolean',
               'briefing_6'          => 'nullable|boolean',
               'briefing_7'          => 'nullable|boolean',
               'briefing_8'          => 'nullable|boolean',
               // TUKS Dermaga
               'dermaga_a_status'    => 'nullable|in:Ada Kegiatan,Nihil',
               'dermaga_a_kegiatan'    => 'nullable|string|max:500',
               'dermaga_b_status'     => 'nullable|in:Ada Kegiatan,Nihil',
               'dermaga_b_kegiatan'   => 'nullable|string|max:500',
               'dermaga_c_status'     => 'nullable|in:Ada Kegiatan,Nihil',
               'dermaga_c_kegiatan'   => 'nullable|string|max:500',
            // Checklist Pejabat Pimpinan PT INALUM
            'dirut_status'        => 'nullable|in:Ada di Tempat,Tidak Ada di Tempat',
            'dir_ops_status'      => 'nullable|in:Ada di Tempat,Tidak Ada di Tempat',
            'dir_hucab_status'    => 'nullable|in:Ada di Tempat,Tidak Ada di Tempat',
            'dir_pengembangan_status' => 'nullable|in:Ada di Tempat,Tidak Ada di Tempat',
            'dir_keuangan_status' => 'nullable|in:Ada di Tempat,Tidak Ada di Tempat',
        ]);

        $lampiranPaths = [];
        $barangBuktiFotoPaths = [];
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $lampiranPaths[] = $file->store('lampiran', 'public');
            }
        }
        if ($request->hasFile('barang_bukti_foto')) {
            foreach ($request->file('barang_bukti_foto') as $file) {
                $barangBuktiFotoPaths[] = $file->store('barang_bukti', 'public');
            }
        }

        // Simpan ke file storage (persistent)
        $newReport = [
            'id' => rand(1000, 9999),
            // Pakai nilai dari form jika tersedia agar detail sesuai input
            'judul' => $request->input('judul') ?? ('Laporan ' . ($request->jenis ?? 'Keamanan')),
            'deskripsi' => $request->input('deskripsi') ?? ('Laporan keamanan ' . ($request->jenis ?? 'umum')),
            // Gunakan tanggal dari input form: prioritas ke 'hari_tanggal' bila tersedia
            'tanggal' => $request->input('hari_tanggal') ?? $request->input('tanggal') ?? now()->toDateString(),
            'jenis' => $request->jenis ?? '-',
            'lokasi' => $request->lokasi ?? '-',
            'shift' => $request->input('shift') ?? '-',
            'lampiran' => $lampiranPaths,
            'barang_bukti_foto' => $barangBuktiFotoPaths,
            'status' => 'pending',
            'created_by' => $user->id,
            'created_at' => now()->toISOString(),
            // Simpan field tambahan jika ada
            // Kejadian
            'kejadian_tanggal_waktu' => $request->kejadian_tanggal_waktu,
            'kejadian_perihal' => $request->kejadian_perihal,
            'kejadian_tempat' => $request->kejadian_tempat,
            'kejadian_tim_penindak' => $request->kejadian_tim_penindak,
            'kejadian_nama_pelapor' => $request->kejadian_nama_pelapor,
            'kejadian_peran_pelapor' => $request->kejadian_peran_pelapor,
            'kejadian_kategori' => $request->kejadian_kategori,
            'pelaku_1_nama' => $request->pelaku_1_nama,
            'pelaku_1_usia' => $request->pelaku_1_usia,
            'pelaku_1_peran' => $request->pelaku_1_peran,
            'pelaku_1_alamat' => $request->pelaku_1_alamat,
            'pelaku_1_status' => $request->pelaku_1_status,
            'pelaku_1_pekerjaan' => $request->pelaku_1_pekerjaan,
            'pelaku_2_nama' => $request->pelaku_2_nama,
            'kronologi_singkat' => $request->kronologi_singkat,
            'petugas_mengamankan' => $request->petugas_mengamankan,
            'tindakan_dilakukan' => $request->tindakan_dilakukan,
            'barang_bukti_jenis' => $request->barang_bukti_jenis,
            'barang_bukti_jumlah' => $request->barang_bukti_jumlah,
            'tindakan_tkp' => $request->tindakan_tkp,
            'penyerahan_pihak' => $request->penyerahan_pihak,
            'pendamping_pemeriksaan' => $request->pendamping_pemeriksaan,
            'hari_tanggal' => $request->input('hari_tanggal') ?? $request->input('hariTanggal') ?? null,
            'waktu_input' => $request->input('waktu_input') ?? $request->input('waktuInput') ?? null,
            'jumlah_personil' => $request->input('jumlah_personil') ?? $request->input('jumlahPersonil') ?? $request->input('jumlah_personel') ?? null,
            'keterangan_personil' => $request->input('keterangan_personil') ?? $request->input('keteranganPersonil') ?? null,
            'alasan_personil' => $request->input('alasan_personil') ?? $request->input('alasanPersonil') ?? null,
            // Field tambahan baru untuk STJ Tanjung Gading
            'team_penyerah' => $request->input('team_penyerah') ?? $request->input('teamPenyerah') ?? null,
            'nama_penyerah' => $request->input('nama_penyerah') ?? $request->input('namaPenyerah') ?? null,
            'team_penerima' => $request->input('team_penerima') ?? $request->input('teamPenerima') ?? null,
            'nama_penerima' => $request->input('nama_penerima') ?? $request->input('namaPenerima') ?? null,
            'situasi' => $request->input('situasi_tg') ?? $request->input('situasi_kt') ?? $request->input('situasi_pk') ?? null,
            'hal_menonjol' => $request->input('hal_menonjol_tg') ?? $request->input('hal_menonjol_kt') ?? $request->input('hal_menonjol_pk') ?? $request->input('hal_menonjol') ?? $request->input('halMenonjol') ?? null,
            'penjelasan_situasi' => $request->input('penjelasan_situasi_tg') ?? $request->input('penjelasan_situasi_kt') ?? $request->input('penjelasan_situasi') ?? $request->input('penjelasanSituasi') ?? null,
            'cuaca' => $request->input('cuaca_tg') ?? $request->input('cuaca_kt') ?? null,
               // CCTV
               'jumlah_cctv' => $request->input('jumlah_cctv') ?? $request->input('jumlahCCTV') ?? $request->input('jumlahCCTVKT') ?? $request->input('jumlahCCTVPK') ?? null,
               'jumlah_cctv_tidak_aktif' => $request->input('jumlah_cctv_tidak_aktif') ?? $request->input('jumlahCCTVTidakAktif') ?? $request->input('jumlahCCTVTidakAktifKT') ?? $request->input('jumlahCCTVTidakAktifPK') ?? null,
               'lokasi_cctv_tidak_aktif' => $request->input('lokasi_cctv_tidak_aktif') ?? $request->input('lokasiCCTVTidakAktif') ?? $request->input('lokasiCCTVTidakAktifKT') ?? $request->input('lokasiCCTVTidakAktifPK') ?? null,
               // Loker Perlengkapan Pemadam
               'loker_tg_status' => $request->loker_tg_status,
               'loker_tg_kendala' => $request->loker_tg_kendala,
               'loker_kt_status' => $request->loker_kt_status,
               'loker_kt_kendala' => $request->loker_kt_kendala,
               'loker_stasiun_status' => $request->loker_stasiun_status,
               'loker_stasiun_kendala' => $request->loker_stasiun_kendala,
               'loker_mobil_status' => $request->loker_mobil_status,
               'loker_mobil_kendala' => $request->loker_mobil_kendala,
            // Rumah Sakit
            'isoman' => $request->isoman,
            'rawat_inap' => $request->rawat_inap,
            'dokter_jaga' => $request->dokter_jaga,
               // Briefing Safety atau Arahan
               'briefing_1' => $request->has('briefing_1_tg') || $request->has('briefing_1_kt') || $request->has('briefing_1') ? true : false,
               'briefing_2' => $request->has('briefing_2_tg') || $request->has('briefing_2_kt') || $request->has('briefing_2') ? true : false,
               'briefing_3' => $request->has('briefing_3_tg') || $request->has('briefing_3_kt') || $request->has('briefing_3') ? true : false,
               'briefing_4' => $request->has('briefing_4_tg') || $request->has('briefing_4_kt') || $request->has('briefing_4') ? true : false,
               'briefing_5' => $request->has('briefing_5_tg') || $request->has('briefing_5_kt') || $request->has('briefing_5') ? true : false,
               'briefing_6' => $request->has('briefing_6_tg') || $request->has('briefing_6_kt') || $request->has('briefing_6') ? true : false,
               'briefing_7' => $request->has('briefing_7_tg') || $request->has('briefing_7_kt') || $request->has('briefing_7') ? true : false,
               'briefing_8' => $request->has('briefing_8_tg') || $request->has('briefing_8_kt') || $request->has('briefing_8') ? true : false,
               // TUKS Dermaga
               'dermaga_a_status' => $request->dermaga_a_status,
               'dermaga_a_kegiatan' => $request->dermaga_a_kegiatan,
               'dermaga_b_status' => $request->dermaga_b_status,
               'dermaga_b_kegiatan' => $request->dermaga_b_kegiatan,
               'dermaga_c_status' => $request->dermaga_c_status,
               'dermaga_c_kegiatan' => $request->dermaga_c_kegiatan,
            // Checklist Pejabat Pimpinan PT INALUM
            'dirut_status' => $request->dirut_status,
            'dir_ops_status' => $request->dir_ops_status,
            'dir_hucab_status' => $request->dir_hucab_status,
            'dir_pengembangan_status' => $request->dir_pengembangan_status,
            'dir_keuangan_status' => $request->dir_keuangan_status,
        ];

        // Baca data existing dari file
        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        // Tambahkan laporan baru
        $reports[] = $newReport;
        
        // Simpan ke file
        file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT));

        // redirect sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dibuat.');
        } elseif ($user->role === 'superadmin') {
            return redirect()->route('superadmin.reports.index')->with('success', 'Laporan berhasil dibuat.');
        } else {
            return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil dibuat.');
        }
    }

    // Detail laporan
    public function show($id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        // Ambil laporan dari file storage (persistent)
        $reportsFile = storage_path('app/reports.json');
        $reportsData = [];
        
        if (file_exists($reportsFile)) {
            $reportsData = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $allReports = collect($reportsData)->map(function ($report) {
            $tanggal = $report['hari_tanggal'] ?? $report['tanggal'] ?? null;
            $judul = $report['judul'] ?? (isset($report['jenis']) ? ('Laporan ' . $report['jenis']) : null);
            $deskripsi = $report['deskripsi']
                ?? ($report['penjelasan_situasi'] ?? null)
                ?? ($report['hal_menonjol'] ?? null);
            return (object) [
                'id' => $report['id'],
                'title' => $judul,
                'description' => $deskripsi,
                'status' => $report['status'],
                'created_at' => \Carbon\Carbon::parse($report['created_at']),
                'created_by' => $report['created_by'],
                'location' => $report['lokasi'] ?? null,
                'priority' => $report['jenis'] ?? null,
                'shift' => $report['shift'] ?? '-',
                'judul' => $judul,
                'deskripsi' => $deskripsi,
                'jenis' => $report['jenis'] ?? null,
                'lokasi' => $report['lokasi'] ?? null,
                'tanggal' => $tanggal,
                'lampiran' => $report['lampiran'] ?? null,
                // Kejadian fields (ensure detail shows exactly what was input)
                'kejadian_tanggal_waktu' => $report['kejadian_tanggal_waktu'] ?? null,
                'kejadian_perihal' => $report['kejadian_perihal'] ?? null,
                'kejadian_tempat' => $report['kejadian_tempat'] ?? null,
                'kejadian_tim_penindak' => $report['kejadian_tim_penindak'] ?? null,
                'kejadian_nama_pelapor' => $report['kejadian_nama_pelapor'] ?? null,
                'kejadian_peran_pelapor' => $report['kejadian_peran_pelapor'] ?? null,
                'kejadian_kategori' => $report['kejadian_kategori'] ?? null,
                'pelaku_1_nama' => $report['pelaku_1_nama'] ?? null,
                'pelaku_1_usia' => $report['pelaku_1_usia'] ?? null,
                'pelaku_1_peran' => $report['pelaku_1_peran'] ?? null,
                'pelaku_1_alamat' => $report['pelaku_1_alamat'] ?? null,
                'pelaku_1_status' => $report['pelaku_1_status'] ?? null,
                'pelaku_1_pekerjaan' => $report['pelaku_1_pekerjaan'] ?? null,
                'pelaku_2_nama' => $report['pelaku_2_nama'] ?? null,
                'kronologi_singkat' => $report['kronologi_singkat'] ?? null,
                'petugas_mengamankan' => $report['petugas_mengamankan'] ?? null,
                'tindakan_dilakukan' => $report['tindakan_dilakukan'] ?? null,
                'barang_bukti_jenis' => $report['barang_bukti_jenis'] ?? null,
                'barang_bukti_jumlah' => $report['barang_bukti_jumlah'] ?? null,
                'barang_bukti_foto' => $report['barang_bukti_foto'] ?? null,
                'tindakan_tkp' => $report['tindakan_tkp'] ?? null,
                'penyerahan_pihak' => $report['penyerahan_pihak'] ?? null,
                'pendamping_pemeriksaan' => $report['pendamping_pemeriksaan'] ?? null,
                'alasan_ditolak' => $report['alasan_ditolak'] ?? null,
                // Field STJ umum per lokasi
                'hari_tanggal' => $report['hari_tanggal'] ?? $report['tanggal'] ?? null,
                'waktu_input' => $report['waktu_input'] ?? $report['waktuInput'] ?? null,
                'jumlah_personil' => $report['jumlah_personil'] ?? $report['jumlahPersonil'] ?? $report['jumlah_personel'] ?? null,
                'keterangan_personil' => $report['keterangan_personil'] ?? $report['keteranganPersonil'] ?? null,
                'alasan_personil' => $report['alasan_personil'] ?? $report['alasanPersonil'] ?? null,
                'team_penyerah' => $report['team_penyerah'] ?? $report['teamPenyerah'] ?? null,
                'nama_penyerah' => $report['nama_penyerah'] ?? $report['namaPenyerah'] ?? null,
                'team_penerima' => $report['team_penerima'] ?? $report['teamPenerima'] ?? null,
                'nama_penerima' => $report['nama_penerima'] ?? $report['namaPenerima'] ?? null,
                'situasi' => $report['situasi'] ?? $report['situasiKT'] ?? $report['situasiPK'] ?? null,
                'penjelasan_situasi' => $report['penjelasan_situasi'] ?? $report['penjelasanSituasi'] ?? null,
                'cuaca' => $report['cuaca'] ?? $report['cuacaKT'] ?? null,
                'hal_menonjol' => $report['hal_menonjol_tg'] ?? $report['hal_menonjol_kt'] ?? $report['hal_menonjol_pk'] ?? $report['hal_menonjol'] ?? $report['halMenonjol'] ?? null,
                // CCTV
                'jumlah_cctv' => $report['jumlah_cctv'] ?? $report['jumlahCCTV'] ?? $report['jumlahCCTVKT'] ?? $report['jumlahCCTVPK'] ?? null,
                'jumlah_cctv_tidak_aktif' => $report['jumlah_cctv_tidak_aktif'] ?? $report['jumlahCCTVTidakAktif'] ?? $report['jumlahCCTVTidakAktifKT'] ?? $report['jumlahCCTVTidakAktifPK'] ?? null,
                'lokasi_cctv_tidak_aktif' => $report['lokasi_cctv_tidak_aktif'] ?? $report['lokasiCCTVTidakAktif'] ?? $report['lokasiCCTVTidakAktifKT'] ?? $report['lokasiCCTVTidakAktifPK'] ?? null,
                // Loker PK
                'loker_tg_status' => $report['loker_tg_status'] ?? null,
                'loker_tg_kendala' => $report['loker_tg_kendala'] ?? null,
                'loker_kt_status' => $report['loker_kt_status'] ?? null,
                'loker_kt_kendala' => $report['loker_kt_kendala'] ?? null,
                'loker_stasiun_status' => $report['loker_stasiun_status'] ?? null,
                'loker_stasiun_kendala' => $report['loker_stasiun_kendala'] ?? null,
                'loker_mobil_status' => $report['loker_mobil_status'] ?? null,
                'loker_mobil_kendala' => $report['loker_mobil_kendala'] ?? null,
                // Rumah Sakit
                'isoman' => $report['isoman'] ?? null,
                'rawat_inap' => $report['rawat_inap'] ?? null,
                'dokter_jaga' => $report['dokter_jaga'] ?? null,
                // Briefing Safety atau Arahan
                'briefing_1' => $report['briefing_1_tg'] ?? $report['briefing_1_kt'] ?? $report['briefing_1'] ?? null,
                'briefing_2' => $report['briefing_2_tg'] ?? $report['briefing_2_kt'] ?? $report['briefing_2'] ?? null,
                'briefing_3' => $report['briefing_3_tg'] ?? $report['briefing_3_kt'] ?? $report['briefing_3'] ?? null,
                'briefing_4' => $report['briefing_4_tg'] ?? $report['briefing_4_kt'] ?? $report['briefing_4'] ?? null,
                'briefing_5' => $report['briefing_5_tg'] ?? $report['briefing_5_kt'] ?? $report['briefing_5'] ?? null,
                'briefing_6' => $report['briefing_6_tg'] ?? $report['briefing_6_kt'] ?? $report['briefing_6'] ?? null,
                'briefing_7' => $report['briefing_7_tg'] ?? $report['briefing_7_kt'] ?? $report['briefing_7'] ?? null,
                'briefing_8' => $report['briefing_8_tg'] ?? $report['briefing_8_kt'] ?? $report['briefing_8'] ?? null,
                // Pejabat Pimpinan
                'dirut_status' => $report['dirut_status'] ?? null,
                'dir_ops_status' => $report['dir_ops_status'] ?? null,
                'dir_hucab_status' => $report['dir_hucab_status'] ?? null,
                'dir_pengembangan_status' => $report['dir_pengembangan_status'] ?? null,
                'dir_keuangan_status' => $report['dir_keuangan_status'] ?? null,
                // TUKS
                'dermaga_a_status' => $report['dermaga_a_status'] ?? null,
                'dermaga_a_kegiatan' => $report['dermaga_a_kegiatan'] ?? null,
                'dermaga_b_status' => $report['dermaga_b_status'] ?? null,
                'dermaga_b_kegiatan' => $report['dermaga_b_kegiatan'] ?? null,
                'dermaga_c_status' => $report['dermaga_c_status'] ?? null,
                'dermaga_c_kegiatan' => $report['dermaga_c_kegiatan'] ?? null,
            ];
        });
        
        $report = $allReports->where('id', $id)->first();
        
        if (!$report) {
            abort(404, 'Laporan tidak ditemukan.');
        }
        
        // Cek akses untuk user biasa
        if ($user->role === 'user' && $report->created_by !== $user->id) {
            abort(403, 'Anda tidak boleh melihat laporan ini.');
        }

        if ($user->role === 'superadmin') {
            return view('superadmin.reports.show', compact('report'));
        } elseif ($user->role === 'admin') {
            return view('admin.reports.show', compact('report'));
        }

        return view('reports.show', compact('report'));
    }

    // Edit laporan
    public function edit($id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        // Ambil laporan dari file storage (persistent)
        $reportsFile = storage_path('app/reports.json');
        $reportsData = [];
        
        if (file_exists($reportsFile)) {
            $reportsData = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $allReports = collect($reportsData)->map(function ($report) {
            return (object) [
                'id' => $report['id'],
                'title' => $report['judul'],
                'description' => $report['deskripsi'],
                'status' => $report['status'],
                'created_at' => \Carbon\Carbon::parse($report['created_at']),
                'created_by' => $report['created_by'],
                'location' => $report['lokasi'],
                'priority' => $report['jenis'],
                'shift' => $report['shift'],
                'judul' => $report['judul'],
                'deskripsi' => $report['deskripsi'],
                'jenis' => $report['jenis'],
                'lokasi' => $report['lokasi'],
                'tanggal' => $report['tanggal'],
                'lampiran' => $report['lampiran'] ?? null,
                'alasan_ditolak' => $report['alasan_ditolak'] ?? null
            ];
        });
        $report = $allReports->where('id', $id)->first();
        
        if (!$report) {
            abort(404, 'Laporan tidak ditemukan.');
        }
        
        if ($user->role !== 'user' || $report->created_by !== $user->id) {
            abort(403, 'Anda tidak berhak mengedit laporan ini.');
        }

        return view('reports.edit', compact('report'));
    }

    // Update laporan
    public function update(Request $request, $id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');

        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal'   => 'nullable|date',
            'jenis'     => 'nullable|string|max:100',
            'lokasi'    => 'nullable|string|max:255',
            'shift'     => 'nullable|string|max:50',
            'lampiran'  => 'nullable|array',
            'lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // Update data di file storage
        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $reportIndex = null;
        foreach ($reports as $index => $report) {
            if ($report['id'] == $id && $report['created_by'] == $user->id) {
                $reportIndex = $index;
                break;
            }
        }
        
        if ($reportIndex === null) {
            abort(403, 'Anda tidak berhak mengubah laporan ini.');
        }
        
        // Update data
        $reports[$reportIndex]['judul'] = $request->judul;
        $reports[$reportIndex]['deskripsi'] = $request->deskripsi;
        $reports[$reportIndex]['tanggal'] = $request->tanggal ?? $reports[$reportIndex]['tanggal'];
        $reports[$reportIndex]['jenis'] = $request->jenis ?? $reports[$reportIndex]['jenis'];
        $reports[$reportIndex]['lokasi'] = $request->lokasi ?? $reports[$reportIndex]['lokasi'];
        $reports[$reportIndex]['shift'] = $request->shift ?? $reports[$reportIndex]['shift'];
        
        // Handle file upload
        if ($request->hasFile('lampiran')) {
            // Hapus lampiran lama jika ada
            if (isset($reports[$reportIndex]['lampiran']) && is_array($reports[$reportIndex]['lampiran'])) {
                foreach ($reports[$reportIndex]['lampiran'] as $oldFile) {
                    Storage::disk('public')->delete($oldFile);
                }
            }
            
            $lampiranPaths = [];
            foreach ($request->file('lampiran') as $file) {
                $lampiranPaths[] = $file->store('lampiran', 'public');
            }
            $reports[$reportIndex]['lampiran'] = $lampiranPaths;
        }
        
        // Simpan ke file
        file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT));

        return redirect()->route(
            $user->role === 'admin' ? 'admin.reports.index' :
            ($user->role === 'superadmin' ? 'superadmin.reports.index' : 'user.reports.index')
        )->with('success', 'Laporan berhasil diperbarui.');
    }

    // Hapus laporan
    public function destroy($id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');

        // Cek apakah laporan ada di file storage
        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $reportIndex = null;
        foreach ($reports as $index => $report) {
            if ($report['id'] == $id) {
                // Cek hak akses
                if ($user->role === 'superadmin' || 
                    ($user->role === 'admin' && $report['created_by'] == $user->id) ||
                    ($user->role === 'user' && $report['created_by'] == $user->id)) {
                    $reportIndex = $index;
                    break;
                }
            }
        }
        
        if ($reportIndex !== null) {
            // Hapus file lampiran jika ada
            if (isset($reports[$reportIndex]['lampiran']) && $reports[$reportIndex]['lampiran']) {
                if (is_array($reports[$reportIndex]['lampiran'])) {
                    foreach ($reports[$reportIndex]['lampiran'] as $file) {
                        if (Storage::disk('public')->exists($file)) {
                            Storage::disk('public')->delete($file);
                        }
                    }
                } else {
                    if (Storage::disk('public')->exists($reports[$reportIndex]['lampiran'])) {
                        Storage::disk('public')->delete($reports[$reportIndex]['lampiran']);
                    }
                }
            }
            
            // Hapus dari array
            unset($reports[$reportIndex]);
            $reports = array_values($reports); // Re-index array
            
            // Simpan ke file
            file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT));
        } else {
            abort(403, 'Anda tidak berhak menghapus laporan ini.');
        }

        // Redirect sesuai role
        if ($user->role === 'superadmin') {
            return redirect()->route('superadmin.reports.index')
                ->with('success', 'Laporan berhasil dihapus.');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.reports.index')
                ->with('success', 'Laporan berhasil dihapus.');
        } else {
            return redirect()->route('user.reports.index')
                ->with('success', 'Laporan berhasil dihapus.');
        }
    }

    // Verifikasi laporan
    public function verify($id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        if (!in_array($user->role, ['admin', 'superadmin'])) {
            abort(403, 'Anda tidak berhak memverifikasi laporan.');
        }

        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $reportIndex = null;
        foreach ($reports as $index => $report) {
            if ($report['id'] == $id) {
                $reportIndex = $index;
                break;
            }
        }

        if ($reportIndex !== null) {
            // Update laporan di file storage
            $reports[$reportIndex]['status'] = 'verified';
            file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT));
        } else {
            abort(404, 'Laporan tidak ditemukan untuk diverifikasi.');
        }

        return back()->with('success', 'Laporan berhasil diverifikasi.');
    }

    // Export laporan ke Excel
    public function exportExcel()
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        if (!in_array($user->role, ['admin', 'superadmin'])) {
            abort(403, 'Anda tidak berhak export laporan.');
        }

        $filename = 'laporan_' . now()->format('Y-m-d_H-i') . '.xlsx';

        return Excel::download(new ReportExport, $filename);
    }
    
    // Tolak laporan dengan alasan
    public function reject(Request $request, $id)
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }
        
        $user = session('user');
        
        if ($user->role !== 'superadmin') {
            abort(403, 'Hanya superadmin yang boleh menolak laporan.');
        }

        $request->validate([
            'alasan_ditolak' => 'required|string|max:255',
        ]);

        // Cek apakah laporan ada di file storage
        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        $reportIndex = null;
        foreach ($reports as $index => $report) {
            if ($report['id'] == $id) {
                $reportIndex = $index;
                break;
            }
        }

        if ($reportIndex !== null) {
            // Update laporan di file storage
            $reports[$reportIndex]['status'] = 'rejected';
            $reports[$reportIndex]['alasan_ditolak'] = $request->alasan_ditolak;
            file_put_contents($reportsFile, json_encode($reports, JSON_PRETTY_PRINT));
        } else {
            abort(404, 'Laporan tidak ditemukan untuk ditolak.');
        }

        return back()->with('success', 'Laporan berhasil ditolak.');
    }

    // Hapus semua laporan (khusus Superadmin)
    public function deleteAll(Request $request)
    {
        // Hapus semua lampiran fisik dan file storage
        $reportsFile = storage_path('app/reports.json');
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
            
            // Hapus semua lampiran fisik
            foreach ($reports as $report) {
                if (isset($report['lampiran']) && $report['lampiran']) {
                    if (is_array($report['lampiran'])) {
                        foreach ($report['lampiran'] as $file) {
                            if (Storage::disk('public')->exists($file)) {
                                Storage::disk('public')->delete($file);
                            }
                        }
                    } else {
                        if (Storage::disk('public')->exists($report['lampiran'])) {
                            Storage::disk('public')->delete($report['lampiran']);
                        }
                    }
                }
            }
            
            // Hapus file storage
            unlink($reportsFile);
        }

        return redirect()->route('superadmin.dashboard')->with('success', 'Semua laporan berhasil dihapus.');
    }


    // Reset demo: kosongkan semua laporan dan nonaktifkan mock secara eksplisit
    public function resetDemo()
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }

        $user = session('user');
        if ($user->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki izin untuk mereset laporan.');
        }

        // Hapus semua file lampiran dan file storage
        $reportsFile = storage_path('app/reports.json');
        $reports = [];
        
        if (file_exists($reportsFile)) {
            $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        
        foreach ($reports as $report) {
            if (isset($report['lampiran']) && $report['lampiran']) {
                if (is_array($report['lampiran'])) {
                    foreach ($report['lampiran'] as $file) {
                        if (Storage::disk('public')->exists($file)) {
                            Storage::disk('public')->delete($file);
                        }
                    }
                } else {
                    if (Storage::disk('public')->exists($report['lampiran'])) {
                        Storage::disk('public')->delete($report['lampiran']);
                    }
                }
            }
        }

        // Hapus file storage
        if (file_exists($reportsFile)) {
            unlink($reportsFile);
        }

        return redirect()->route('superadmin.reports.index')->with('success', 'Laporan berhasil direset.');
    }


}