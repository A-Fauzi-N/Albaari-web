<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KegiatansResource\Pages;
use App\Models\Kegiatan;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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

class KegiatansResource extends Resource
{
    protected static ?string $model = Kegiatan::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Kegiatan';

    protected static ?string $modelLabel = 'Kegiatan';

    protected static ?string $pluralModelLabel = 'Kegiatan';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kegiatan')
                    ->description('Detail kegiatan sosial yang akan ditampilkan di halaman publik website.')
                    ->icon('heroicon-o-calendar-days')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama_kegiatan')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Program Beasiswa Anak Yatim 2025')
                            ->helperText('Gunakan nama yang jelas dan informatif.')
                            ->columnSpanFull(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal Pelaksanaan')
                            ->required()
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->helperText('Tanggal kegiatan dijadwalkan berlangsung.'),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Kegiatan')
                            ->rows(5)
                            ->placeholder('Jelaskan tujuan, sasaran, dan detail kegiatan ini...')
                            ->helperText('Deskripsi ini akan ditampilkan di halaman detail kegiatan.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Gambar Kegiatan')
                    ->description('Upload foto utama yang akan ditampilkan di kartu dan halaman detail kegiatan.')
                    ->icon('heroicon-o-photo')
                    ->collapsible()
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Foto Kegiatan')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['16:9', '4:3'])
                            ->disk('public')
                            ->directory('kegiatan')
                            ->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Bisa upload lebih dari 1 foto. Format: JPG, PNG, WebP. Maks: 3MB per file.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('')
                    ->disk('public')
                    ->width(60)
                    ->height(40)
                    ->defaultImageUrl(url('/img/no-image.png'))
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),

                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap()
                    ->limit(60),

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color(fn($record) => $record->tanggal >= now()->toDateString() ? 'success' : 'gray'),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->wrap()
                    ->placeholder('Tidak ada deskripsi.')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\Filter::make('akan_datang')
                    ->label('Akan Datang')
                    ->query(fn(Builder $query) => $query->where('tanggal', '>=', now()->toDateString())),
                Tables\Filters\Filter::make('sudah_lewat')
                    ->label('Sudah Selesai')
                    ->query(fn(Builder $query) => $query->where('tanggal', '<', now()->toDateString())),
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
            ->emptyStateIcon('heroicon-o-calendar-days')
            ->emptyStateHeading('Belum ada kegiatan')
            ->emptyStateDescription('Tambahkan kegiatan sosial agar tampil di halaman publik website.');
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
            'index'  => Pages\ListKegiatan::route('/'),
            'create' => Pages\CreateKegiatan::route('/create'),
            'edit'   => Pages\EditKegiatan::route('/{record}/edit'),
        ];
    }
}
