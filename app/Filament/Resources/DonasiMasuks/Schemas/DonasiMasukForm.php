<?php

namespace App\Filament\Resources\DonasiMasuks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonasiMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Donatur')
                ->description('Pilih akun terdaftar atau isi data donatur secara manual.')
                ->icon('heroicon-o-user-circle')
                ->columns(2)
                ->schema([
                    Select::make('user_id')
                        ->label('Akun Terdaftar')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->placeholder('Cari nama user...')
                        ->helperText('Biarkan kosong jika donatur tidak memiliki akun.')
                        ->live()
                        ->afterStateUpdated(fn($set) => $set('nama_donatur', null))
                        ->columnSpanFull(),

                    TextInput::make('nama_donatur')
                        ->label('Nama Donatur')
                        ->placeholder('Isi jika donatur tidak memiliki akun')
                        ->maxLength(255)
                        ->helperText('Wajib diisi jika kolom "Akun Terdaftar" dikosongkan.')
                        ->disabled(fn(Get $get): bool => filled($get('user_id')))
                        ->dehydrated(),

                    TextInput::make('no_hp')
                        ->label('No. HP / WhatsApp')
                        ->placeholder('+62 8xx xxxx xxxx')
                        ->maxLength(20)
                        ->helperText('Nomor yang bisa dihubungi untuk konfirmasi donasi.'),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->placeholder('email@contoh.com')
                        ->maxLength(255)
                        ->helperText('Email donatur untuk keperluan notifikasi.'),
                ]),

            Section::make('Detail Donasi')
                ->description('Jenis donasi, kegiatan tujuan, dan status verifikasi.')
                ->icon('heroicon-o-clipboard-document-list')
                ->columns(2)
                ->schema([
                    Select::make('jenis_donasi_id')
                        ->label('Jenis Donasi')
                        ->relationship('jenisDonasi', 'nama_jenis')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->helperText('Pilih kategori donasi yang sesuai.'),

                    Select::make('status')
                        ->label('Status Verifikasi')
                        ->options([
                            'pending'  => 'Menunggu Verifikasi',
                            'valid'    => 'Valid / Diterima',
                            'ditolak'  => 'Ditolak',
                        ])
                        ->default('pending')
                        ->required()
                        ->native(false)
                        ->helperText('Ubah ke "Valid" setelah bukti transfer dikonfirmasi.')
                        // [SECURITY FIX] Catat audit log setiap kali status diubah admin
                        ->afterStateUpdated(function ($state, $record) {
                            if ($record && $record->status !== $state) {
                                \App\Services\AuditService::logStatusDonasi(
                                    $record->id,
                                    $record->status,
                                    $state
                                );
                                // Set status langsung ke model (karena sudah dikeluarkan dari $fillable)
                                $record->status = $state;
                                $record->save();
                            }
                        })
                        ->live(),

                    Select::make('kegiatan_id')
                        ->label('Tujuan Kegiatan')
                        ->relationship('kegiatan', 'nama_kegiatan')
                        ->searchable()
                        ->preload()
                        ->placeholder('Umum / Tidak spesifik')
                        ->helperText('Kegiatan yang menjadi tujuan donasi ini.')
                        ->columnSpanFull(),
                ]),

            Section::make('Donasi Uang')
                ->description('Isi bagian ini jika donasi berupa uang tunai / transfer.')
                ->icon('heroicon-o-banknotes')
                ->columns(1)
                ->collapsed()
                ->schema([
                    TextInput::make('nominal')
                        ->label('Nominal (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->placeholder('Contoh: 500000')
                        ->helperText('Nominal uang yang didonasikan.')
                        ->minValue(1000),
                ]),

            Section::make('Donasi Barang')
                ->description('Isi bagian ini jika donasi berupa barang.')
                ->icon('heroicon-o-cube')
                ->columns(2)
                ->collapsed()
                ->schema([
                    TextInput::make('nama_barang')
                        ->label('Nama Barang')
                        ->placeholder('Contoh: Beras, Pakaian Layak Pakai')
                        ->helperText('Jenis barang yang didonasikan.')
                        ->maxLength(255),

                    TextInput::make('jumlah')
                        ->label('Jumlah / Satuan')
                        ->numeric()
                        ->placeholder('Contoh: 10')
                        ->helperText('Jumlah satuan barang.')
                        ->minValue(1),
                ]),

            Section::make('Bukti Transfer')
                ->description('Foto bukti transfer atau serah terima barang.')
                ->icon('heroicon-o-paper-clip')
                ->collapsible()
                ->schema([
                    FileUpload::make('bukti_transfer')
                        ->label('Foto Bukti Transfer / Serah Terima')
                        ->disk('public')
                        ->directory('bukti-donasi')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios(['4:3', '16:9', '1:1'])
                        ->maxSize(2048)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->downloadable()
                        ->openable()
                        ->helperText('Format: JPG, PNG, WebP. Maks: 2MB.')
                        ->columnSpanFull(),
                ]),

        ]);
    }
}