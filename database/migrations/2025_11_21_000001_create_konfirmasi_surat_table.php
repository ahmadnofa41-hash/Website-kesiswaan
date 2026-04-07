<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konfirmasi_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggaran_id')->nullable()->constrained('pelanggaran')->onDelete('cascade');
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->onDelete('cascade');
            $table->foreignId('orangtua_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('jenis_konfirmasi');
            $table->timestamp('tanggal_konfirmasi')->nullable();
            $table->string('status')->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konfirmasi_surat');
    }
};
