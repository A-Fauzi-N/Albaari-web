<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom discord_webhook ke tabel pengaturan_situs.
     * Digunakan untuk notifikasi otomatis ke channel Discord
     * setiap kali ada donasi masuk / bukti upload.
     */
    public function up(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->string('discord_webhook')->nullable()
                ->after('twitter')
                ->comment('URL Discord Webhook untuk notifikasi donasi otomatis');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->dropColumn('discord_webhook');
        });
    }
};
