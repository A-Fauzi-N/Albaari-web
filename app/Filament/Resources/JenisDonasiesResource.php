<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisDonasiesResource\Pages;
use App\Models\JenisDonasi;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JenisDonasiesResource extends Resource
{
    protected static ?string $model = JenisDonasi::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $navigationLabel = 'Jenis Donasi';

    protected static ?string $modelLabel = 'Jenis Donasi';

    protected static ?string $pluralModelLabel = 'Jenis Donasi';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Donasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Jenis Donasi')
                    ->description('Kategori donasi yang dapat dipilih oleh donatur saat melakukan donasi.')
                    ->icon('heroicon-o-tag')
                    ->schema([
                        TextInput::make('nama_jenis')
                            ->label('Nama Jenis Donasi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Donasi Uang, Zakat Fitrah, Infak')
                            ->helperText('Nama ini akan muncul sebagai pilihan di form donasi.')
                            ->columnSpanFull(),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->maxLength(500)
                            ->placeholder('Jelaskan peruntukan atau ketentuan jenis donasi ini...')
                            ->helperText('Opsional. Deskripsi singkat untuk membantu donatur memahami jenis ini.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_jenis')
                    ->label('Nama Jenis Donasi')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-o-tag'),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(80)
                    ->wrap()
                    ->placeholder('Tidak ada deskripsi.')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('donasi_masuks_count')
                    ->label('Total Donasi')
                    ->counts('donasiMasuks')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                EditAction::make(),
                ActionGroup::make([
                    DeleteAction::make(),
                    ForceDeleteAction::make(),
                    RestoreAction::make(),
                ])->tooltip('Lainnya'),
            ])
            ->bulkActions([
                ActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->striped()
            ->emptyStateIcon('heroicon-o-tag')
            ->emptyStateHeading('Belum ada jenis donasi')
            ->emptyStateDescription('Tambahkan kategori donasi agar donatur dapat memilih jenis donasinya.');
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
            'index'  => Pages\ListJenisDonasies::route('/'),
            'create' => Pages\CreateJenisDonasi::route('/create'),
            'edit'   => Pages\EditJenisDonasi::route('/{record}/edit'),
        ];
    }
}
