<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uji_konsekuensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained('permohonans')->cascadeOnDelete();
            $table->foreignId('dilakukan_oleh_user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_uji');
            $table->enum('kategori_informasi', ['terbuka', 'dikecualikan', 'sebagian_dikecualikan']);
            $table->text('dasar_hukum_pengecualian')->nullable();
            $table->string('jangka_waktu_pengecualian')->nullable();
            $table->text('kesimpulan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uji_konsekuensis');
    }
};
