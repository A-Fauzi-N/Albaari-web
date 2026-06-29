<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * DATABASE SECURITY FIX MIGRATION
 * =================================
 * Catatan: semua INDEX sudah dipindah ke migration create masing-masing tabel.
 * File ini hanya menangani perubahan tipe kolom (unsigned) yang tidak bisa
 * dilakukan di migration create karena tabel sudah terlanjur dibuat sebelumnya.
 *
 * [1] UNSIGNED — nominal & jumlah tidak boleh negatif
 */
return new class extends Migration
{
    public function up(): void
    {
        // nominal & jumlah di donasi_masuk sudah unsigned di migration create-nya,
        // tapi jika DB lama masih signed, migration ini akan mengubahnya.
        Schema::table('donasi_masuk', function (Blueprint $table) {
            $table->unsignedInteger('nominal')->nullable()->change();
            $table->unsignedInteger('jumlah')->nullable()->change();
        });

        Schema::table('donasi_keluar', function (Blueprint $table) {
            $table->unsignedInteger('jumlah')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('donasi_masuk', function (Blueprint $table) {
            $table->integer('nominal')->nullable()->change();
            $table->integer('jumlah')->nullable()->change();
        });

        Schema::table('donasi_keluar', function (Blueprint $table) {
            $table->integer('jumlah')->nullable()->change();
        });
    }
};
