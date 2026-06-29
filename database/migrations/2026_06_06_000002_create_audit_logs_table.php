<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AUDIT LOG TABLE
 * ================
 * Mencatat setiap perubahan status donasi (pending → valid / ditolak).
 *
 * Tanpa audit log, tidak ada jejak siapa yang mengubah status donasi,
 * kapan, dan dari IP mana. Ini kritis untuk:
 * - Deteksi insider threat (admin mengvalidasi donasi fiktif)
 * - Investigasi sengketa donasi
 * - Kepatuhan transparansi lembaga
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Siapa yang melakukan aksi
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->comment('Admin/donatur yang melakukan aksi');

            // Aksi apa yang dilakukan
            $table->string('action', 50)
                ->comment('create | update | delete | status_change | login | logout');

            // Tabel & record yang terdampak
            $table->string('table_name', 60)->nullable()
                ->comment('Nama tabel yang diubah, contoh: donasi_masuk');
            $table->unsignedBigInteger('record_id')->nullable()
                ->comment('ID record yang diubah');

            // Nilai sebelum & sesudah (JSON)
            $table->json('old_values')->nullable()
                ->comment('Nilai kolom sebelum diubah');
            $table->json('new_values')->nullable()
                ->comment('Nilai kolom setelah diubah');

            // Konteks request
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('url', 500)->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Index untuk query audit yang umum
            $table->index('action',                      'idx_audit_action');
            $table->index(['table_name', 'record_id'],   'idx_audit_table_record');
            $table->index('user_id',                     'idx_audit_user');
            $table->index('created_at',                  'idx_audit_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
