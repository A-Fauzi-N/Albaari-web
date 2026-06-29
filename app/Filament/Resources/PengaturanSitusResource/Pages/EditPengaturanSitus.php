<?php

namespace App\Filament\Resources\PengaturanSitusResource\Pages;

use App\Filament\Resources\PengaturanSitusResource;
use Filament\Resources\Pages\EditRecord;

class EditPengaturanSitus extends EditRecord
{
    protected static string $resource = PengaturanSitusResource::class;

    protected function getHeaderActions(): array
    {
        return [];
        // Tidak ada tombol hapus — pengaturan tidak boleh dihapus
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Pengaturan situs berhasil disimpan';
    }
}
