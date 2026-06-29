<?php

namespace App\Filament\Resources\DonasiKeluarsResource\Pages;

use App\Filament\Resources\DonasiKeluarsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDonasiKeluars extends ListRecords
{
    protected static string $resource = DonasiKeluarsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
