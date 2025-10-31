<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $user;

    public function __construct()
    {
        $this->user = session('user');
    }

    public function collection()
    {
        // Sumber data: gabungan mock + data yang tersimpan di session
        $mock = collect([
            (object) [
                'id' => 1,
                'judul' => 'Laporan Keamanan Gedung A',
                'deskripsi' => 'Kerusakan CCTV di lantai 3',
                'status' => 'pending',
                'created_at' => now()->subDays(2),
                'updated_at' => null,
            ],
            (object) [
                'id' => 2,
                'judul' => 'Laporan Keamanan Parkir',
                'deskripsi' => 'Pintu gerbang parkir bermasalah',
                'status' => 'verified',
                'created_at' => now()->subDays(5),
                'updated_at' => null,
            ],
            (object) [
                'id' => 3,
                'judul' => 'Laporan Keamanan Akses',
                'deskripsi' => 'Kartu akses tidak terdeteksi',
                'status' => 'rejected',
                'created_at' => now()->subDays(1),
                'updated_at' => null,
            ],
        ]);

        $sessionReports = collect(session('reports', []))->map(function ($r) {
            $obj = (object) $r;
            // Normalisasi field agar ada judul/deskripsi
            if (!isset($obj->judul) && isset($obj->title)) {
                $obj->judul = $obj->title;
            }
            if (!isset($obj->deskripsi) && isset($obj->description)) {
                $obj->deskripsi = $obj->description;
            }
            return $obj;
        });

        $data = $mock->merge($sessionReports);

        // Jika admin → hanya export yang sudah diverifikasi
        if ($this->user && $this->user->role === 'admin') {
            $data = $data->filter(fn ($r) => strtolower($r->status ?? '') === 'verified');
        }

        return $data->values();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul',
            'Deskripsi',
            'Status',
            'Dibuat',
            'Diupdate'
        ];
    }

    public function map($report): array
    {
        return [
            $report->id,
            $report->judul,
            $report->deskripsi,
            ucfirst($report->status),
            $report->created_at ? $report->created_at->format('d-m-Y H:i') : '-',
            $report->updated_at ? $report->updated_at->format('d-m-Y H:i') : '-',
        ];
    }
}