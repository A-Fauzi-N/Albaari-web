<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonisResource\Pages;
use App\Models\Testimoni;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ToggleColumn;

class TestimonisResource extends Resource
{
    protected static ?string $model = Testimoni::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Testimoni';

    protected static ?string $modelLabel = 'Testimoni';

    protected static ?string $pluralModelLabel = 'Testimoni';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pemberi Testimoni')
                    ->description('Informasi identitas orang yang memberikan testimoni.')
                    ->icon('heroicon-o-user-circle')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Budi Santoso'),

                        TextInput::make('jabatan')
                            ->label('Jabatan / Peran')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Donatur Aktif, Penerima Manfaat, Relawan'),

                        FileUpload::make('foto')
                            ->label('Foto Profil')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['1:1'])
                            ->directory('testimoni')
                            ->maxSize(1024)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Gunakan foto persegi (1:1). Format: JPG, PNG. Maks: 1MB.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Isi Testimoni')
                    ->description('Konten testimoni yang akan ditampilkan di halaman beranda website.')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        Textarea::make('isi')
                            ->label('Isi Testimoni')
                            ->required()
                            ->rows(4)
                            ->maxLength(500)
                            ->placeholder('Tulis pengalaman atau kesan terhadap Albaari Foundation...')
                            ->helperText('Maksimal 500 karakter. Gunakan kalimat yang tulus dan singkat.')
                            ->columnSpanFull(),

                        Select::make('rating')
                            ->label('Rating Kepuasan')
                            ->options([
                                '5' => '⭐⭐⭐⭐⭐  —  Sangat Puas (5)',
                                '4' => '⭐⭐⭐⭐  —  Puas (4)',
                                '3' => '⭐⭐⭐  —  Cukup (3)',
                            ])
                            ->default('5')
                            ->required()
                            ->native(false),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Beranda')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->helperText('Aktifkan agar testimoni ini muncul di halaman beranda publik.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('')
                    ->circular()
                    ->size(44)
                    ->defaultImageUrl(url('/img/no-image.png')),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->description(fn($record) => $record->jabatan)
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('isi')
                    ->label('Testimoni')
                    ->limit(80)
                    ->wrap()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn($state) => str_repeat('⭐', (int) $state) . '  (' . $state . ')')
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Tampil')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('rating')
                    ->label('Filter Rating')
                    ->options([
                        '5' => '5 Bintang',
                        '4' => '4 Bintang',
                        '3' => '3 Bintang',
                    ])
                    ->placeholder('Semua Rating'),

                Tables\Filters\Filter::make('is_active')
                    ->label('Aktif Saja')
                    ->query(fn($query) => $query->where('is_active', true))
                    ->toggle(),
            ])
            ->actions([
                EditAction::make(),
                ActionGroup::make([
                    DeleteAction::make(),
                ])->tooltip('Lainnya'),
            ])
            ->bulkActions([
                ActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->striped()
            ->emptyStateIcon('heroicon-o-chat-bubble-left-right')
            ->emptyStateHeading('Belum ada testimoni')
            ->emptyStateDescription('Tambahkan testimoni dari donatur atau penerima manfaat untuk ditampilkan di website.');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTestimonis::route('/'),
            'create' => Pages\CreateTestimoni::route('/create'),
            'edit'   => Pages\EditTestimoni::route('/{record}/edit'),
        ];
    }
}