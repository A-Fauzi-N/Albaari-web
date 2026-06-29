<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as RequestFacade;

class AuditService
{
    /**
     * Catat aksi ke audit_logs.
     *
     * Contoh penggunaan di controller admin:
     *   AuditService::log('status_change', 'donasi_masuk', $donasi->id, [
     *       'status' => $donasi->getOriginal('status'),
     *   ], [
     *       'status' => $newStatus,
     *   ]);
     */
    public static function log(
        string  $action,
        ?string $tableName  = null,
        ?int    $recordId   = null,
        ?array  $oldValues  = null,
        ?array  $newValues  = null
    ): void {
        try {
            AuditLog::create([
                'user_id'    => Auth::id(),
                'action'     => $action,
                'table_name' => $tableName,
                'record_id'  => $recordId,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => RequestFacade::ip(),
                'user_agent' => substr(RequestFacade::userAgent() ?? '', 0, 500),
                'url'        => substr(RequestFacade::fullUrl(), 0, 500),
            ]);
        } catch (\Throwable $e) {
            // Audit log tidak boleh mengganggu flow utama
            \Illuminate\Support\Facades\Log::warning('[Audit] Gagal mencatat log: ' . $e->getMessage());
        }
    }

    /**
     * Shorthand untuk log perubahan status donasi.
     */
    public static function logStatusDonasi(int $donasiId, string $oldStatus, string $newStatus): void
    {
        self::log(
            action:    'status_change',
            tableName: 'donasi_masuk',
            recordId:  $donasiId,
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $newStatus],
        );
    }
}
