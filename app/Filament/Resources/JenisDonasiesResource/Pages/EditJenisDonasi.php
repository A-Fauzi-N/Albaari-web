<?php

namespace App\Filament\Resources\JenisDonasiesResource\Pages;

use App\Filament\Resources\JenisDonasiesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisDonasi extends EditRecord
{
    protected static string $resource = JenisDonasiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
