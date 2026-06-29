<?php

namespace App\Filament\Resources\KegiatansResource\Pages;

use App\Filament\Resources\KegiatansResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatan extends ListRecords
{
    protected static string $resource = KegiatansResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
