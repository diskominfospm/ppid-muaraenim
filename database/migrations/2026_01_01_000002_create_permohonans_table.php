<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_registrasi')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('rincian_informasi');
            $table->text('tujuan_penggunaan');
            $table->enum('cara_memperoleh', ['melihat', 'salinan_hardcopy', 'salinan_softcopy']);
            $table->enum('cara_mengirim', ['ambil_langsung', 'email', 'pos', 'kurir']);
            $table->foreignId('opd_tujuan_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'didisposisi',
                'diproses',
                'dikabulkan',
                'dikabulkan_sebagian',
                'ditolak',
                'selesai',
            ])->default('diajukan');
            $table->date('tanggal_ajukan');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_perpanjangan')->nullable();
            $table->text('alasan_perpanjangan')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->string('file_jawaban_path')->nullable();
            $table->string('file_jawaban_nama_asli')->nullable();
            $table->foreignId('opd_disposisi_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->foreignId('diverifikasi_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dijawab_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonans');
    }
};
