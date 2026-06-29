<?php

namespace App\Filament\Resources\DonasiMasuks;

use App\Filament\Resources\DonasiMasuks\Pages\CreateDonasiMasuk;
use App\Filament\Resources\DonasiMasuks\Pages\EditDonasiMasuk;
use App\Filament\Resources\DonasiMasuks\Pages\ListDonasiMasuks;
use App\Filament\Resources\DonasiMasuks\Schemas\DonasiMasukForm;
use App\Filament\Resources\DonasiMasuks\Tables\DonasiMasuksTable;
use App\Models\DonasiMasuk;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DonasiMasukResource extends Resource
{
    protected static ?string $model = DonasiMasuk::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Donasi Masuk';

    protected static ?string $modelLabel = 'Donasi';

    protected static ?string $pluralModelLabel = 'Donasi Masuk';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Donasi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return DonasiMasukForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonasiMasuksTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListDonasiMasuks::route('/'),
            'create' => CreateDonasiMasuk::route('/create'),
            'edit'   => EditDonasiMasuk::route('/{record}/edit'),
        ];
    }
}