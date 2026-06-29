<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimsResource\Pages;
use App\Models\Tim;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class TimsResource extends Resource
{
    protected static ?string $model = Tim::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Tim';

    protected static ?string $modelLabel = 'Anggota Tim';

    protected static ?string $pluralModelLabel = 'Tim';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil Anggota Tim')
                    ->description('Data anggota tim yang ditampilkan di halaman Tentang Kami')
                    ->icon('heroicon-o-user-group')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Nama anggota tim')
                            ->columnSpanFull(),

                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Founder, Koordinator Program'),

                        TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(1)
                            ->helperText('Angka lebih kecil tampil lebih awal'),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),

                Section::make('Foto & Sosial Media')
                    ->description('Foto profil dan link sosial media')
                    ->icon('heroicon-o-photo')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Foto Profil')
                            ->image()
                            ->imageEditor()
                            ->directory('tim')
                            ->maxSize(1024)
                            ->helperText('Format: JPG, PNG. Maks: 1MB. Gunakan foto persegi.')
                            ->columnSpanFull(),

                        TextInput::make('facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('facebook.com/username'),

                        TextInput::make('instagram')
                            ->label('Instagram URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('instagram.com/username'),

                        TextInput::make('linkedin')
                            ->label('LinkedIn URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('linkedin.com/in/username'),

                        TextInput::make('twitter')
                            ->label('Twitter / X URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('twitter.com/username'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(url('/img/no-image.png')),

                Tables\Columns\TextColumn::make('urutan')
                    ->label('#')
                    ->sortable()
                    ->width(50),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('urutan', 'asc')
            ->reorderable('urutan')
            ->filters([
                Tables\Filters\Filter::make('is_active')
                    ->label('Aktif saja')
                    ->query(fn($query) => $query->where('is_active', true)),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                ActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTims::route('/'),
            'create' => Pages\CreateTim::route('/create'),
            'edit'   => Pages\EditTim::route('/{record}/edit'),
        ];
    }
}