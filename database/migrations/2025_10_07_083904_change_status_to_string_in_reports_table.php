<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        // Kembalikan lagi ke enum kalau rollback
        DB::statement("
            ALTER TABLE reports 
            MODIFY COLUMN status ENUM('pending', 'verified', 'ditolak') 
            NOT NULL DEFAULT 'pending'
        ");
    }
};
