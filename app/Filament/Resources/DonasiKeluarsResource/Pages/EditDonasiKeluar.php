<?php

namespace App\Filament\Resources\DonasiKeluarsResource\Pages;

use App\Filament\Resources\DonasiKeluarsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDonasiKeluar extends EditRecord
{
    protected static string $resource = DonasiKeluarsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
