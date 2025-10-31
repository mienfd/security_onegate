<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
        'jenis',
        'lokasi',
        'shift',
        'lampiran',
        'status',
        'created_by',
    ];

    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}