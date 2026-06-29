<?php

namespace App\Filament\Resources\PengaturanSitusResource\Pages;

use App\Filament\Resources\PengaturanSitusResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListPengaturanSitus extends ListRecords
{
    protected static string $resource = PengaturanSitusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Pengaturan')
                ->visible(fn() => \App\Models\PengaturanSitus::count() === 0),
        ];
    }
}
