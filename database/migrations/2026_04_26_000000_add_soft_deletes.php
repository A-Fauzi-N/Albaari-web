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
        Schema::table('donasi_masuk', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('donasi_keluar', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('kegiatan', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('jenis_donasi', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donasi_masuk', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('donasi_keluar', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('jenis_donasi', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
