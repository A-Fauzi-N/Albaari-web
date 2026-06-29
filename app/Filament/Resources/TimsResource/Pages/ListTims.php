<?php

namespace App\Filament\Resources\TimsResource\Pages;

use App\Filament\Resources\TimsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTims extends ListRecords
{
    protected static string $resource = TimsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
