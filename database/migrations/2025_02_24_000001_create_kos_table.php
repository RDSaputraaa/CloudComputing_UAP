<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_kos');
            $table->string('slug')->unique();
            $table->enum('tipe', ['Putra', 'Putri', 'Campur'])->default('Campur');
            $table->unsignedInteger('harga_per_bulan');
            $table->string('lokasi');
            $table->string('kota')->default('Bandar Lampung');
            $table->text('alamat_lengkap');
            $table->text('fasilitas');
            $table->unsignedInteger('jumlah_kamar_tersedia')->default(1);
            $table->string('kontak_wa', 30);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
