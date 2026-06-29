<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_masuk', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('nama_donatur')->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp', 20)->nullable();

            $table->foreignId('jenis_donasi_id')
                ->constrained('jenis_donasi')
                ->cascadeOnDelete();

            $table->foreignId('kegiatan_id')
                ->nullable()
                ->constrained('kegiatan')
                ->nullOnDelete();

            $table->unsignedInteger('nominal')->nullable();
            $table->string('nama_barang')->nullable();
            $table->unsignedInteger('jumlah')->nullable();

            $table->string('bukti_transfer')->nullable();

            $table->enum('status', ['pending', 'valid', 'ditolak'])
                ->default('pending');

            $table->timestamps();

            $table->index('status',              'idx_donasi_masuk_status');
            $table->index('email',               'idx_donasi_masuk_email');
            $table->index('created_at',          'idx_donasi_masuk_created_at');
            $table->index(['user_id', 'status'], 'idx_donasi_masuk_user_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_masuk');
    }
};
