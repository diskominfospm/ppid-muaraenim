<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_informasi_publiks', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('ringkasan');
            $table->enum('kategori', ['berkala', 'serta_merta', 'setiap_saat', 'dikecualikan']);
            $table->foreignId('opd_id')->constrained('opds')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('file_nama_asli')->nullable();
            $table->string('url_eksternal')->nullable();
            $table->integer('tahun');
            $table->boolean('is_published')->default(false);
            $table->integer('jumlah_diakses')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_informasi_publiks');
    }
};
