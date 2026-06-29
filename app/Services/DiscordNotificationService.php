<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class DiscordNotificationService
{
    public static function send(string $webhookUrl, array $embed): bool
    {
        if (empty($webhookUrl)) {
            return false;
        }

        $payload = json_encode([
            'username' => 'Albaari Donasi Bot',
            'embeds'   => [$embed],
        ]);

        try {
            $ch = curl_init($webhookUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);

            $response  = curl_exec($ch);
            $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Log::warning('[Discord] cURL error: ' . $curlError);
                return false;
            }

            if ($httpCode >= 200 && $httpCode < 300) {
                return true;
            }

            Log::warning('[Discord] HTTP ' . $httpCode . ' — Response: ' . $response);
            return false;

        } catch (\Throwable $e) {
            Log::warning('[Discord] Exception: ' . $e->getMessage());
            return false;
        }
    }

    public static function notifikasiDonasiMasuk(
        string $webhookUrl, string $nama, string $noHp, string $nominal,
        string $jenisDonasi, ?string $kegiatan = null, ?string $email = null
    ): bool {
        $fields = [
            ['name' => '👤 Donatur',  'value' => $nama,        'inline' => true],
            ['name' => '📞 No HP',    'value' => $noHp,        'inline' => true],
            ['name' => '🏷️ Jenis',   'value' => $jenisDonasi, 'inline' => true],
            ['name' => '💰 Nominal',  'value' => 'Rp ' . number_format((float)$nominal, 0, ',', '.'), 'inline' => true],
        ];
        if ($kegiatan) $fields[] = ['name' => '🎯 Kegiatan', 'value' => $kegiatan, 'inline' => false];
        if ($email)    $fields[] = ['name' => '📧 Email',    'value' => $email,    'inline' => true];

        return self::send($webhookUrl, [
            'title'       => '🔔 Donasi Uang Baru Masuk!',
            'description' => "Donasi baru sedang **menunggu verifikasi**. Silakan cek panel admin.",
            'color'       => 0xF5A623,
            'fields'      => $fields,
            'footer'      => ['text' => 'Albaari Foundation • ' . now()->translatedFormat('d M Y, H:i')],
        ]);
    }

    public static function notifikasiBuktiUpload(
        string $webhookUrl, string $nama, string $nominal
    ): bool {
        return self::send($webhookUrl, [
            'title'       => '📎 Bukti Transfer Diupload',
            'description' => "**{$nama}** telah upload bukti transfer **Rp " . number_format((float)$nominal, 0, ',', '.') . "**. Mohon segera verifikasi.",
            'color'       => 0x01B3AA,
            'fields'      => [
                ['name' => '👤 Nama',    'value' => $nama,    'inline' => true],
                ['name' => '💰 Nominal', 'value' => 'Rp ' . number_format((float)$nominal, 0, ',', '.'), 'inline' => true],
            ],
            'footer' => ['text' => 'Albaari Foundation • ' . now()->translatedFormat('d M Y, H:i')],
        ]);
    }

    public static function notifikasiDonasiBarang(
        string $webhookUrl, string $nama, string $noHp,
        string $jenisBarang, string $jumlah, string $metode
    ): bool {
        return self::send($webhookUrl, [
            'title'       => '📦 Donasi Barang Baru!',
            'description' => "Ada donasi barang baru yang perlu ditindaklanjuti.",
            'color'       => 0x27AE60,
            'fields'      => [
                ['name' => '👤 Donatur',     'value' => $nama,        'inline' => true],
                ['name' => '📞 No HP',        'value' => $noHp,        'inline' => true],
                ['name' => '📦 Jenis Barang', 'value' => $jenisBarang, 'inline' => true],
                ['name' => '🔢 Jumlah',       'value' => $jumlah,      'inline' => true],
                ['name' => '🚚 Metode',        'value' => $metode,      'inline' => true],
            ],
            'footer' => ['text' => 'Albaari Foundation • ' . now()->translatedFormat('d M Y, H:i')],
        ]);
    }

    public static function notifikasiPendaftaranPlp(
        string $webhookUrl, string $nama, string $noHp,
        string $program, string $bentuk
    ): bool {
        return self::send($webhookUrl, [
            'title'       => '🤝 Pendaftar PLP / Relawan Baru!',
            'description' => "Seseorang mendaftar sebagai relawan / program langsung peduli.",
            'color'       => 0x8E44AD,
            'fields'      => [
                ['name' => '👤 Nama',     'value' => $nama,    'inline' => true],
                ['name' => '📞 No HP',    'value' => $noHp,    'inline' => true],
                ['name' => '📋 Program',  'value' => $program, 'inline' => true],
                ['name' => '🛠️ Bentuk',  'value' => $bentuk,  'inline' => true],
            ],
            'footer' => ['text' => 'Albaari Foundation • ' . now()->translatedFormat('d M Y, H:i')],
        ]);
    }
}
