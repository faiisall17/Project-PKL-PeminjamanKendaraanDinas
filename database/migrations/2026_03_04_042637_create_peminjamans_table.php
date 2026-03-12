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
         Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kendaraan_id')
              ->constrained('kendaraans')
              ->onDelete('cascade');

        $table->string('nama_peminjam');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->text('keperluan');
        $table->string('nomor_surat');
        $table->string('kode_dinas');
        $table->year('tahun');

        $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])
              ->default('menunggu');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
