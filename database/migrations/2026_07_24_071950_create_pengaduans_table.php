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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');                            // Judul Laporan
            $table->string('kategori');                         // Infrastruktur, Kebersihan, dll.
            $table->string('lokasi');                           // Lokasi Kejadian
            $table->text('deskripsi');                          // Detail Kejadian
            $table->string('foto')->nullable();                 // Path Foto Bukti (Boleh kosong)
            $table->boolean('is_anonim')->default(false);       // Kirim sebagai Anonim (true/false)
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending'); // Status Laporan
            $table->timestamps();                               // Menjadikan otomatis ada created_at & updated_at
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
