<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ExportController extends Controller
{
    public function exportWord($id)
    {
        try {
            if (!session('auth')) {
                return redirect()->route('login');
            }
            
            $user = session('user');
            
            // Baca data dari file JSON
            $reportsFile = storage_path('app/reports.json');
            $reports = [];
            
            if (file_exists($reportsFile)) {
                $reports = json_decode(file_get_contents($reportsFile), true) ?? [];
            }
            
            // Cari laporan berdasarkan ID
            $report = collect($reports)->firstWhere('id', $id);
            
            if (!$report) {
                return redirect()->back()->with('error', 'Laporan tidak ditemukan.');
            }
            
            // Pilih generator berdasarkan jenis
            if (($report['jenis'] ?? '') === 'Kejadian') {
                return $this->generateKejadianWord($report);
            }
            
            // Generate Word document based on location (STJ)
            if ($report['lokasi'] === 'Kuala Tanjung') {
                return $this->generateKualaTanjungWord($report);
            } else {
                return $this->generateTanjungGadingWord($report);
            }
                
        } catch (\Exception $e) {
            \Log::error('Export Word Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export: ' . $e->getMessage());
        }
    }

    private function ensureTempDir(): void
    {
        $dir = storage_path('app/temp');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    private function streamWord(PhpWord $phpWord, string $filename)
    {
        $this->ensureTempDir();

        // Tulis ke file sementara
        $filepath = storage_path('app/temp/' . $filename);
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filepath);

        // Validasi ukuran file (mencegah file kosong/korup)
        if (!file_exists($filepath) || filesize($filepath) < 200) {
            \Log::error('Export Word: file tidak valid atau kosong: ' . $filepath);
            return redirect()->back()->with('error', 'Gagal membuat file Word (file kosong/invalid).');
        }

        // Bersihkan output buffer yang bisa merusak file biner
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($filepath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ])->deleteFileAfterSend(true);
    }

    private function generateKejadianWord(array $report)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        $section = $phpWord->addSection();

        // Salam
        $section->addText('Selamat ' . $this->salamBaku($report['kejadian_tanggal_waktu'] ?? null) . ' Komandan.', ['bold' => true]);
        $section->addText('Izin melaporkan.');
        $section->addTextBreak(1);

        // Perihal
        $perihal = $report['kejadian_perihal'] ?? ('Kejadian ' . ($report['kejadian_kategori'] ?? '')); 
        $section->addText('Perihal : ' . $perihal . '.', ['bold' => true]);
        $section->addTextBreak(1);

        // A. Data Umum
        $dt = $this->formatDateTimeIndo($report['kejadian_tanggal_waktu'] ?? null);
        $tim = $report['kejadian_tim_penindak'] ?? ($report['kejadian_nama_pelapor'] ?? '');
        $pelapor = $report['kejadian_nama_pelapor'] ?? '';
        $peranPelapor = $report['kejadian_peran_pelapor'] ?? '';
        $tempat = $report['kejadian_tempat'] ?? ($report['lokasi'] ?? '');

        $pelaku1 = trim(($report['pelaku_1_nama'] ?? '') . ' ' . (($report['pelaku_1_peran'] ?? '') ? '(' . $report['pelaku_1_peran'] . ')' : ''));
        $pelaku1 .= ($report['pelaku_1_usia'] ?? null) ? ', ' . $report['pelaku_1_usia'] . ' Thn' : '';
        $pelaku1 .= ($report['pelaku_1_status'] ?? null) ? ', status ' . $report['pelaku_1_status'] : '';
        $pelaku1 .= ($report['pelaku_1_alamat'] ?? null) ? ', alamat ' . $report['pelaku_1_alamat'] : '';
        $pelaku1 .= ($report['pelaku_1_pekerjaan'] ?? null) ? ' (' . $report['pelaku_1_pekerjaan'] . ')' : '';
        $pelaku2 = $report['pelaku_2_nama'] ?? null;

        $kategori = $report['kejadian_kategori'] ?? '-';

        $section->addText('A. ' . $dt . ' ' . ($tim ? ($tim . ' ') : '') . 'telah mengamankan kejadian kategori ' . $kategori . ' di ' . $tempat . '.', ['bold' => false]);
        if ($pelapor || $peranPelapor) {
            $section->addText('   Pelapor: ' . trim($pelapor . ($peranPelapor ? ' (' . $peranPelapor . ')' : '')) . '.');
        }
        if (trim($pelaku1) !== '') {
            $section->addText('   Diduga pelaku: ' . $pelaku1 . '.');
        }
        if ($pelaku2) {
            $section->addText('   Pelaku 2 (jika ada): ' . $pelaku2 . '.');
        }
        $section->addTextBreak(1);

        // B. Kronologi
        $section->addText('B. Adapun kronologi singkat kejadian sebagai berikut :', ['bold' => true]);
        $krono = $report['kronologi_singkat'] ?? '-';
        $lines = preg_split("/\r?\n/", trim($krono));
        if ($lines && count($lines) > 0 && $lines[0] !== '') {
            $i = 1;
            foreach ($lines as $ln) {
                $section->addText($i . '. ' . trim($ln));
                $i++;
            }
        } else {
            $section->addText('1. ' . ($report['petugas_mengamankan'] ? ('Petugas ' . $report['petugas_mengamankan'] . ' menemukan kejadian.') : 'Kejadian ditemukan oleh petugas.'));
            $section->addText('2. ' . ($report['tindakan_dilakukan'] ? ('Melakukan tindakan: ' . $report['tindakan_dilakukan']) : 'Dilakukan pengamanan dan pemeriksaan di TKP.'));
            $section->addText('3. Situasi diamankan dan dilakukan pendalaman.');
        }
        $section->addTextBreak(1);

        // C. Barang Bukti
        $bbJenis = $report['barang_bukti_jenis'] ?? null;
        $bbJumlah = $report['barang_bukti_jumlah'] ?? null;
        $section->addText('C. Barang Bukti:', ['bold' => true]);
        $section->addText('   - Jenis: ' . ($bbJenis ?: '-'));
        $section->addText('   - Jumlah: ' . ($bbJumlah !== null ? $bbJumlah : '-') );
        $section->addText('   - Foto: ' . ((isset($report['barang_bukti_foto']) && count($report['barang_bukti_foto'])>0) ? 'Terlampir' : 'Tidak ada'));
        $section->addTextBreak(1);

        // D. Tindakan & Penyerahan
        $section->addText('D. Tindakan & Penyerahan:', ['bold' => true]);
        $section->addText('   - Tindakan di TKP: ' . ($report['tindakan_tkp'] ?? ($report['tindakan_dilakukan'] ?? '-')));
        $section->addText('   - Penyerahan ke Pihak Berwenang: ' . ($report['penyerahan_pihak'] ?? '-'));
        $section->addText('   - Pendamping Pemeriksaan: ' . ($report['pendamping_pemeriksaan'] ?? '-'));
        $section->addTextBreak(1);

        // E. Kesimpulan
        $section->addText('E. Kesimpulan:', ['bold' => true]);
        $section->addText('   1. Tindakan yang dilakukan benar terjadi berdasarkan bukti dan petunjuk.');
        $section->addText('   2. Pelaku telah merencanakan kejahatan dan dimungkinkan terdapat pihak lain terlibat.');
        $section->addTextBreak(1);

        // Rekomendasi
        $section->addText('Rekomendasi :', ['bold' => true]);
        $section->addText('Dapat memberikan sanksi tegas kepada pelaku sebagai efek jera dan contoh.');
        $section->addTextBreak(1);

        // Penutup
        $section->addText('Demikian dilaporkan kepada Komandan, selanjutnya mohon petunjuk.');
        $section->addText('Dok. Terlampir', ['bold' => true]);

        $filename = 'Laporan_Kejadian_' . ($report['lokasi'] ?? 'Inalum') . '_' . date('Y-m-d_H-i-s') . '.docx';
        return $this->streamWord($phpWord, $filename);
    }

    private function generateKualaTanjungWord($report)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);
        
        $section = $phpWord->addSection();
        
        // Header
        $section->addText('Yth. Komandan', ['bold' => true]);
        $section->addTextBreak(1);
        $section->addText('Selamat pagi ijin melaporkan serah terima jaga Pengamanan ISP Kuala Tanjung sebagai berikut :', ['bold' => true]);
        $section->addTextBreak(1);
        
        // Informasi dasar
        $section->addText('Hari : ' . $this->getDayName($report['hari_tanggal']), ['bold' => true]);
        $section->addText('Tanggal : ' . $this->formatDate($report['hari_tanggal']), ['bold' => true]);
        $section->addText('Pukul : 07.30 Wib', ['bold' => true]);
        $section->addTextBreak(1);
        
        // Katim
        $section->addText('Katim ' . ($report['team_penyerah'] ?? 'Delta Kuta') . ' a.n ' . ($report['nama_penyerah'] ?? 'Nanang Ys') . ' telah selesai melaksanakan tugas dan tanggung jawab Pengamanan shift 1 selanjutnya tugas dan tanggung jawab Pengamanan shift 2 diserahkan kepada Katim ' . ($report['team_penerima'] ?? 'Bravo Mus') . ' ' . ($report['nama_penerima'] ?? 'Muliyadi') . '.');
        $section->addTextBreak(1);
        
        // Situasi
        $section->addText('- Situasi ' . ($report['situasi'] ?? 'aman dan terkendali'));
        $section->addText('- Hal hal yang menonjol, ' . ($report['hal_menonjol'] ?? 'Nihil'));
        $section->addText('- Cuaca ' . ($report['cuaca'] ?? 'cerah'));
        
        // Dermaga
        $section->addText('- Dermaga A : ' . ($report['dermaga_a_kegiatan'] ?? 'Tidak ada kegiatan'));
        $section->addText('- Dermaga B : ' . ($report['dermaga_b_kegiatan'] ?? 'Tidak ada kegiatan'));
        $section->addText('- Dalu dalu/Water Intek aman');
        $section->addText('- Lahan Ex PLTU aman');
        $section->addTextBreak(1);
        
        // CCTV
        $section->addText('Cctv, sedang dalam perbaikan.');
        $section->addTextBreak(1);
        
        // Penutup
        $section->addText('Demikian dilaporkan Komandan, selanjutnya mohon petunjuk');
        $section->addTextBreak(1);
        $section->addText('Dokumentasi Terlampir', ['bold' => true]);
        
        // Save file
        $filename = 'Surat_Terima_Jaga_Kuala_Tanjung_' . date('Y-m-d_H-i-s') . '.docx';
        return $this->streamWord($phpWord, $filename);
    }
    
    private function generateTanjungGadingWord($report)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);
        
        $section = $phpWord->addSection();
        
        // Header
        $section->addText('Selamat Pagi Komandan', ['bold' => true, 'size' => 14]);
        $section->addTextBreak(1);
        $section->addText('ijin melaporkan :', ['bold' => true]);
        $section->addTextBreak(1);
        
        // A. Serah terima jaga
        $section->addText('A. Serah terima jaga pengamanan kompleks perumahan ' . $report['lokasi'] . ' dari Shift-1 ke Shift-2.', ['bold' => true]);
        $section->addTextBreak(1);
        
        // B. Informasi dasar
        $section->addText('B. Hari         : ' . $this->getDayName($report['hari_tanggal']), ['bold' => true]);
        $section->addText('Tanggal        : ' . $this->formatDate($report['hari_tanggal']));
        $section->addText('Team ' . ($report['team_penerima'] ?? 'Bravo Taga') . ' Shift 2 ke-3');
        $section->addText('Jumlah         : ' . ($report['jumlah_personil'] ?? '0') . ' orang');
        $section->addTextBreak(1);
        
        $section->addText('Situasi    : ' . ($report['situasi'] ?? 'Aman'));
        $section->addText('Haljol.    : ' . ($report['hal_menonjol'] ?? 'Nihil'));
        $section->addText('Cuaca.    : ' . ($report['cuaca'] ?? 'Mendung'));
        $section->addTextBreak(1);
        
        // C. Katim
        $section->addText('C. Katim ' . ($report['team_penerima'] ?? 'Bravo Taga') . ' A.n ' . ($report['nama_penerima'] ?? 'Mukino') . ' telah menerima tugas dan tanggung jawab pengamanan komplex perumahan ' . $report['lokasi'] . ' dari Team ' . ($report['team_penyerah'] ?? 'Delta Taga') . '. Selanjutnya Team ' . ($report['team_penerima'] ?? 'Bravo Taga') . ' siap melaksanakan tugas dan tanggung jawab pengamanan Shift-2 di Kompleks Perumahan ' . $report['lokasi'] . '.');
        $section->addTextBreak(1);
        
        // D. Pejabat Pimpinan
        $section->addText('D. Pejabat Pimp. PT. INALUM :', ['bold' => true]);
        $section->addText('1. Dirut PT Inalum Ibu MELATI SARNITA : ' . ($report['dirut_status'] ?? 'Tidak di tempat'));
        $section->addText('2. Dir Ops PT Inalum Bpk IVAN ERMISYAM : ' . ($report['dir_ops_status'] ?? 'Tidak di tempat'));
        $section->addText('3. Dir Hucab Bpk BENNY ALEXANDER FD. WIWOHO : ' . ($report['dir_hucab_status'] ?? 'Tidak di tempat'));
        $section->addText('4. Dir Pengembangan Bpk ARIF HAENDRA : ' . ($report['dir_pengembangan_status'] ?? 'Tidak di tempat'));
        $section->addText('5. Dir Keuangan Bpk KEN PERMANA : ' . ($report['dir_keuangan_status'] ?? 'Tidak di tempat'));
        $section->addTextBreak(1);
        
        // E. Rumah Sakit
        $section->addText('E. Rumah Sakit / SOH', ['bold' => true]);
        $section->addText('  1. isoman            : ' . ($report['isoman'] ?? 'Nihil'));
        $section->addText('  2. Rawat inap     : ' . ($report['rawat_inap'] ?? '0') . ' Orang');
        $section->addText('  3. Dokter Jaga   : ' . ($report['dokter_jaga'] ?? 'Dr. Tria'));
        $section->addTextBreak(1);
        
        // F. CCTV
        $section->addText('F. CCTV', ['bold' => true]);
        $section->addText('Jumlah     : ' . ($report['jumlah_cctv'] ?? '60') . ' Titik');
        $section->addText('Aktif.       : ' . ($report['jumlah_cctv'] ?? '56') . ' Titik');
        $section->addText('Offline     : ' . ($report['jumlah_cctv_tidak_aktif'] ?? '4') . ' Titik');
        if ($report['lokasi_cctv_tidak_aktif']) {
            $section->addText('Ket: ' . $report['lokasi_cctv_tidak_aktif']);
        }
        $section->addTextBreak(1);
        
        // Safety Briefing
        $section->addText('SAFETY BRIVEING :', ['bold' => true]);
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
        
        foreach ($briefingTexts as $i => $text) {
            $status = $report['briefing_' . $i] ? '✓' : '✗';
            $section->addText($i . '. ' . $text . ' [' . $status . ']');
        }
        
        $section->addTextBreak(1);
        $section->addText('Demikian dilaporkan', ['bold' => true]);
        $section->addText('Dokumentasi terlampir', ['bold' => true]);
        
        // Save file
        $filename = 'Surat_Terima_Jaga_Tanjung_Gading_' . date('Y-m-d_H-i-s') . '.docx';
        return $this->streamWord($phpWord, $filename);
    }
    
    private function getDayName($date)
    {
        if (!$date) return 'Selasa';
        
        $days = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin', 
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        
        $dayName = date('l', strtotime($date));
        return $days[$dayName] ?? 'Selasa';
    }
    
    private function formatDate($date)
    {
        if (!$date) return '30. September 2025';
        
        $months = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        
        $dateObj = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$dateObj) return '30. September 2025';
        
        $day = $dateObj->format('d');
        $month = $months[$dateObj->format('m')] ?? 'September';
        $year = $dateObj->format('Y');
        
        return $day . '. ' . $month . ' ' . $year;
    }

    private function formatDateTimeIndo(?string $dateTime): string
    {
        if (!$dateTime) return '-';
        try {
            $dt = new \DateTime($dateTime);
            $hari = $this->getDayName($dt->format('Y-m-d'));
            $tgl = $dt->format('d');
            $bulan = ["01"=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'][$dt->format('m')] ?? $dt->format('m');
            $tahun = $dt->format('Y');
            $jam = $dt->format('H.i');
            return $hari . ' ' . $tgl . ' ' . $bulan . ' ' . $tahun . ' Pukul ' . $jam . ' Wib';
        } catch (\Throwable $e) {
            return $dateTime;
        }
    }

    private function salamBaku(?string $dateTime): string
    {
        if (!$dateTime) return 'Pagi';
        try {
            $h = (int) (new \DateTime($dateTime))->format('H');
            if ($h < 11) return 'Pagi';
            if ($h < 15) return 'Siang';
            if ($h < 18) return 'Sore';
            return 'Malam';
        } catch (\Throwable $e) {
            return 'Pagi';
        }
    }
}