<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // Kode laporan unik (contoh: LAP-001)
            $table->enum('jenis', ['Surat Terima Jaga', 'Kejadian', 'Patroli', 'P2K3']);
            $table->date('tanggal');
            $table->enum('lokasi', ['Kuala Tanjung', 'Tanjung Gading']);
            $table->enum('shift', ['1', '2', '3']); // Shift 1, 2, 3
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lampiran')->nullable(); // untuk file upload
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
