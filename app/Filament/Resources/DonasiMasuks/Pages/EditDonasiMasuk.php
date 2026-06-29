<?php

namespace App\Filament\Resources\DonasiMasuks\Pages;

use App\Filament\Resources\DonasiMasuks\DonasiMasukResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonasiMasuk extends EditRecord
{
    protected static string $resource = DonasiMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
