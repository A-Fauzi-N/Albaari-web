<?php

namespace App\Filament\Resources\DonasiMasuks\Pages;

use App\Filament\Resources\DonasiMasuks\DonasiMasukResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonasiMasuks extends ListRecords
{
    protected static string $resource = DonasiMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
