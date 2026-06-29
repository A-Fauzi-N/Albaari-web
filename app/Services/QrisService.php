<?php

namespace App\Services;

/**
 * QrisService — Generator QRIS Dynamic (EMVCo MPQR / QRIS Indonesia)
 *
 * Referensi spesifikasi:
 *  - Bank Indonesia: Standar QRIS (PADG No. 21/18/PADG/2019)
 *  - EMVCo: Consumer Presented QR Specification v1.1
 *
 * Cara kerja:
 *  Membangun string TLV (Tag-Length-Value) sesuai format QRIS,
 *  kemudian menghasilkan QR code dalam format Data URI (PNG) menggunakan
 *  library bacon/bacon-qr-code yang sudah tersedia di Laravel.
 */
class QrisService
{
    /**
     * Generate Data URI PNG dari QRIS dynamic.
     *
     * @param  string  $nmid          Nomor ID Merchant (NMID) dari bank penerbit
     * @param  string  $merchantName  Nama merchant (maks 25 karakter)
     * @param  int     $nominal       Nominal donasi dalam Rupiah
     * @param  string  $city          Kota merchant (default: JAKARTA)
     * @return string  Data URI "data:image/png;base64,..." untuk ditampilkan di <img>
     */
    public static function generateDataUri(
        string $nmid,
        string $merchantName,
        int $nominal,
        string $city = 'JAKARTA'
    ): string {
        $qrString = self::buildQrisString($nmid, $merchantName, $nominal, $city);
        return self::renderToDataUri($qrString);
    }

    /**
     * Bangun string QRIS sesuai format EMVCo TLV.
     */
    public static function buildQrisString(
        string $nmid,
        string $merchantName,
        int $nominal,
        string $city = 'JAKARTA'
    ): string {
        // ── Merchant Account Information (tag 26) ──────────────────────────
        // Sub-tag 00: GUID acquirer
        // Sub-tag 01: Merchant ID / NMID
        $mai = self::tlv('00', 'com.qris.id')
             . self::tlv('01', strtoupper($nmid));
        $merchantAccount = self::tlv('26', $mai);

        // ── Nominal ─────────────────────────────────────────────────────────
        // Tag 54: Transaction Amount
        $amountTag = self::tlv('54', (string) $nominal);

        // ── Merchant info ────────────────────────────────────────────────────
        $merchantNameTag = self::tlv('59', strtoupper(substr($merchantName, 0, 25)));
        $cityTag         = self::tlv('60', strtoupper(substr($city, 0, 15)));

        // ── Gabungkan semua field (urutan sesuai spesifikasi QRIS) ───────────
        $raw = self::tlv('00', '01')          // Payload Format Indicator
             . self::tlv('01', '12')          // Point of Initiation Method: 12 = Dynamic
             . $merchantAccount
             . self::tlv('52', '8099')        // Merchant Category Code: Social/Charity
             . self::tlv('53', '360')         // Transaction Currency: 360 = IDR
             . $amountTag
             . self::tlv('58', 'ID')          // Country Code
             . $merchantNameTag
             . $cityTag
             . self::tlv('62', self::tlv('05', 'DONASI')) // Additional Data: Bill Number
             . self::tlv('63', '0000');        // CRC placeholder (4 digit, akan dihitung)

        // Ganti CRC placeholder dengan nilai CRC16-CCITT yang benar
        $crc = self::crc16($raw);
        return substr($raw, 0, -4) . strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    /**
     * TLV helper: format "tag" + length (2 digit) + value.
     */
    private static function tlv(string $tag, string $value): string
    {
        return $tag . str_pad(strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }

    /**
     * CRC16-CCITT (polynomial 0x1021, initial 0xFFFF).
     * Standar checksum yang dipakai QRIS / EMVCo.
     */
    private static function crc16(string $str): int
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($str); $i++) {
            $crc ^= (ord($str[$i]) << 8);
            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
            }
        }
        return $crc & 0xFFFF;
    }

    /**
     * Render string QRIS ke Data URI PNG menggunakan BaconQrCode.
     * Package ini sudah tersedia di Laravel (dipakai oleh package lain).
     */
    private static function renderToDataUri(string $qrString): string
    {
        // Coba BaconQrCode (tersedia via composer di project Laravel)
        if (class_exists(\BaconQrCode\Writer::class)) {
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(400, 2),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            $svg    = $writer->writeString($qrString);
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        }

        // Fallback: gunakan Google Charts API (tidak butuh library)
        $encoded = urlencode($qrString);
        return "https://chart.googleapis.com/chart?chs=400x400&cht=qr&chl={$encoded}&choe=UTF-8";
    }
}
