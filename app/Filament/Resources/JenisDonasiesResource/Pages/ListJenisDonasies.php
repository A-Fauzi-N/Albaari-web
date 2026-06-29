<?php

namespace App\Filament\Resources\JenisDonasiesResource\Pages;

use App\Filament\Resources\JenisDonasiesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisDonasies extends ListRecords
{
    protected static string $resource = JenisDonasiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
