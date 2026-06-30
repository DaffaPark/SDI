<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_izin_sakit', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pegawai')->index();
            $table->string('nama_pegawai', 150);
            $table->date('tanggal');
            $table->enum('jenis', ['izin', 'sakit']);
            $table->unsignedSmallInteger('id_shift')->default(4);
            $table->text('alasan');
            $table->string('surat_sakit_path')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending')->index();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_izin_sakit');
    }
};