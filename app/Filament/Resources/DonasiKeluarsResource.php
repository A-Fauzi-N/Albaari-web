<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonasiKeluarsResource\Pages;
use App\Models\DonasiKeluar;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Select;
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

class DonasiKeluarsResource extends Resource
{
    protected static ?string $model = DonasiKeluar::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static ?string $navigationLabel = 'Donasi Keluar';

    protected static ?string $modelLabel = 'Donasi Keluar';

    protected static ?string $pluralModelLabel = 'Donasi Keluar';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Donasi';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Penyaluran Donasi')
                    ->description('Catat penyaluran dana dari total saldo donasi yang telah terkumpul ke kegiatan yang dituju.')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->columns(2)
                    ->schema([
                        Select::make('kegiatan_id')
                            ->label('Kegiatan Tujuan')
                            ->relationship('kegiatan', 'nama_kegiatan')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Pilih kegiatan yang akan menerima penyaluran dana.')
                            ->columnSpanFull(),

                        Select::make('donasi_masuk_id')
                            ->label('Sumber Donasi Masuk (Opsional)')
                            ->relationship('donasiMasuk', 'nama_donatur', fn ($query) => $query->where('status', 'valid'))
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih donasi sumber jika ada')
                            ->helperText('Opsional. Hubungkan ke donasi masuk tertentu sebagai sumber dana.')
                            ->columnSpanFull(),

                        TextInput::make('jumlah')
                            ->label('Jumlah Disalurkan (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('Contoh: 250000')
                            ->helperText('Nominal dana yang disalurkan dari total saldo donasi terkumpul.')
                            ->minValue(1000),

                        TextInput::make('nama_barang')
                            ->label('Nama Barang (jika berupa barang)')
                            ->placeholder('Contoh: Beras 10 kg, Pakaian')
                            ->helperText('Isi jika penyaluran berupa barang. Kosongkan jika berupa uang.'),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->placeholder('Catatan tambahan mengenai penyaluran ini...')
                            ->helperText('Opsional.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kegiatan.nama_kegiatan')
                    ->label('Kegiatan Tujuan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap()
                    ->limit(50),

                Tables\Columns\TextColumn::make('donasiMasuk.nama_donatur')
                    ->label('Sumber Donatur')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Disalurkan')
                    ->money('IDR', true)
                    ->sortable()
                    ->placeholder('—')
                    ->color('success'),

                Tables\Columns\TextColumn::make('nama_barang')
                    ->label('Barang')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(60)
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Salur')
                    ->dateTime('d M Y')
                    ->description(fn ($record) => $record->created_at?->format('H:i'))
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            ->emptyStateIcon('heroicon-o-arrow-up-tray')
            ->emptyStateHeading('Belum ada penyaluran donasi')
            ->emptyStateDescription('Dana yang disalurkan dari total saldo donasi akan tercatat di sini.');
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
            'index'  => Pages\ListDonasiKeluars::route('/'),
            'create' => Pages\CreateDonasiKeluar::route('/create'),
            'edit'   => Pages\EditDonasiKeluar::route('/{record}/edit'),
        ];
    }
}
