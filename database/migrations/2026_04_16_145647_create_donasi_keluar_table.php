<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donasi_masuk_id')
                ->nullable()
                ->constrained('donasi_masuk')
                ->nullOnDelete();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatan')
                ->onDelete('cascade');
            $table->unsignedInteger('jumlah')->nullable();
            $table->string('nama_barang')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index('kegiatan_id', 'idx_donasi_keluar_kegiatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_keluar');
    }
};
