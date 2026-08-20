<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keberatans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_keberatan')->unique();
            $table->foreignId('permohonan_id')->constrained('permohonans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('alasan_kasus', [
                'tidak_ditanggapi',
                'ditolak_alasan',
                'tidak_sesuai',
                'biaya_tidak_wajar',
                'penyampaian_melampaui_waktu',
                'tidak_memenuhi_permintaan',
            ]);
            $table->text('uraian_keberatan');
            $table->date('tanggal_ajukan');
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['diajukan', 'diproses', 'ditanggapi'])->default('diajukan');
            $table->text('tanggapan')->nullable();
            $table->string('file_tanggapan_path')->nullable();
            $table->foreignId('ditangani_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keberatans');
    }
};
