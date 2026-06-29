<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambahkan kolom QRIS Dynamic ke tabel pengaturan_situs.
 *
 * qris_nmid          → Nomor ID merchant QRIS (NMID), contoh: ID1234567890123
 * qris_merchant_name → Nama merchant yang tampil di aplikasi e-wallet donatur (maks 25 karakter)
 *
 * Kedua nilai ini didapat dari bank/acquirer yang menerbitkan QRIS untuk lembaga.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->string('qris_nmid', 30)->nullable()->after('discord_webhook')
                ->comment('NMID / Merchant ID QRIS dari bank penerbit');
            $table->string('qris_merchant_name', 25)->nullable()->after('qris_nmid')
                ->comment('Nama merchant QRIS, maks 25 karakter');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->dropColumn(['qris_nmid', 'qris_merchant_name']);
        });
    }
};
