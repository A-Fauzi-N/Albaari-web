<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengaturanSitusResource\Pages;
use App\Models\PengaturanSitus;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class PengaturanSitusResource extends Resource
{
    protected static ?string $model = PengaturanSitus::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $modelLabel = 'Pengaturan';

    protected static ?string $pluralModelLabel = 'Pengaturan Situs';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Organisasi')
                    ->description('Informasi utama yang tampil di seluruh halaman website.')
                    ->icon('heroicon-o-building-office')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama_organisasi')
                            ->label('Nama Organisasi')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Albaari Foundation')
                            ->helperText('Nama ini tampil di navbar, footer, dan tab browser.')
                            ->columnSpanFull(),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->maxLength(300)
                            ->placeholder('Deskripsi singkat yang tampil di footer dan halaman About...')
                            ->helperText('Maksimal 300 karakter.')
                            ->columnSpanFull(),

                        Textarea::make('visi')
                            ->label('Visi Organisasi')
                            ->rows(3)
                            ->placeholder('Menjadi lembaga...')
                            ->helperText('Ditampilkan di halaman Tentang Kami.'),

                        Textarea::make('misi')
                            ->label('Misi Organisasi')
                            ->rows(3)
                            ->placeholder('1. Mengelola donasi secara transparan...')
                            ->helperText('Gunakan angka atau bullet untuk memudahkan pembacaan.'),

                        FileUpload::make('logo')
                            ->label('Logo Organisasi')
                            ->image()
                            ->imageEditor()
                            ->directory('pengaturan')
                            ->maxSize(512)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                            ->helperText('Disarankan PNG transparan. Maks: 512KB.'),

                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->directory('pengaturan')
                            ->maxSize(128)
                            ->acceptedFileTypes(['image/x-icon', 'image/png'])
                            ->helperText('Format ICO atau PNG 32×32px. Maks: 128KB.'),
                    ]),

                Section::make('Informasi Kontak')
                    ->description('Data kontak yang tampil di navbar, footer, dan halaman Kontak.')
                    ->icon('heroicon-o-phone')
                    ->columns(2)
                    ->schema([
                        TextInput::make('email')
                            ->label('Email Resmi')
                            ->email()
                            ->maxLength(100)
                            ->placeholder('info@albaarifoundation.org')
                            ->helperText('Email untuk dihubungi oleh donatur atau mitra.'),

                        TextInput::make('telepon')
                            ->label('Nomor WhatsApp / Telepon')
                            ->maxLength(20)
                            ->placeholder('+62 812 3456 7890')
                            ->helperText('Nomor aktif yang dapat dihubungi.'),

                        TextInput::make('alamat')
                            ->label('Alamat Lengkap')
                            ->maxLength(255)
                            ->placeholder('Jl. Contoh No. 1, Kota, Provinsi')
                            ->helperText('Alamat kantor atau sekretariat.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Sosial Media')
                    ->description('Tautan media sosial yang tampil di navbar dan footer.')
                    ->icon('heroicon-o-globe-alt')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('facebook')
                            ->label('Facebook')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('facebook.com/albaarifoundation'),

                        TextInput::make('instagram')
                            ->label('Instagram')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('instagram.com/albaarifoundation'),

                        TextInput::make('youtube')
                            ->label('YouTube')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('youtube.com/@albaarifoundation'),

                        TextInput::make('twitter')
                            ->label('Twitter / X')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('twitter.com/albaarifoundation'),
                    ]),

                // ─────────────────────────────────────────────────
                //  QRIS DYNAMIC
                // ─────────────────────────────────────────────────
                Section::make('Pembayaran QRIS')
                    ->description('Konfigurasi QRIS Dynamic — QR yang tampil pada halaman donasi akan otomatis berisi nominal sesuai input donatur.')
                    ->icon('heroicon-o-qr-code')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('qris_nmid')
                            ->label('NMID (Nomor ID Merchant)')
                            ->maxLength(30)
                            ->placeholder('ID1234567890123')
                            ->helperText('Didapat dari bank/acquirer penerbit QRIS Anda. Format: ID diikuti angka.')
                            ->columnSpanFull(),

                        TextInput::make('qris_merchant_name')
                            ->label('Nama Merchant QRIS')
                            ->maxLength(25)
                            ->placeholder('ALBAARI FOUNDATION')
                            ->helperText('Nama yang muncul di aplikasi e-wallet donatur. Maksimal 25 karakter, huruf kapital disarankan.'),
                    ]),

                // ─────────────────────────────────────────────────
                //  DISCORD WEBHOOK
                // ─────────────────────────────────────────────────
                Section::make('Notifikasi Discord')
                    ->description('Kirim notifikasi otomatis ke channel Discord setiap kali ada donasi masuk, bukti upload, atau pendaftaran relawan baru.')
                    ->icon('heroicon-o-bell-alert')
                    ->collapsible()
                    ->schema([
                        TextInput::make('discord_webhook')
                            ->label('Discord Webhook URL')
                            ->url()
                            ->maxLength(512)
                            ->placeholder('https://discord.com/api/webhooks/...')
                            ->dehydrateStateUsing(fn ($state) => $state ? trim($state) : null)
                            ->helperText('
                                Cara mendapatkan webhook:
                                1. Buka channel Discord yang diinginkan
                                2. Klik ikon ⚙️ (Edit Channel) → Integrations → Webhooks
                                3. Klik "New Webhook" → salin URL-nya ke sini.
                                Kosongkan jika tidak ingin menggunakan notifikasi Discord.
                            ')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik Halaman Beranda')
                    ->description('Angka yang ditampilkan di bagian statistik halaman utama.')
                    ->icon('heroicon-o-chart-bar')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('stat_penerima')
                            ->label('Penerima Manfaat')
                            ->placeholder('Contoh: 100+')
                            ->maxLength(20)
                            ->helperText('Jumlah penerima manfaat yang telah terbantu.'),

                        TextInput::make('stat_program')
                            ->label('Program Sosial')
                            ->placeholder('Contoh: 20+')
                            ->maxLength(20)
                            ->helperText('Jumlah program sosial yang telah berjalan.'),

                        TextInput::make('stat_relawan')
                            ->label('Relawan Aktif')
                            ->placeholder('Contoh: 50+')
                            ->maxLength(20)
                            ->helperText('Jumlah relawan yang aktif berkontribusi.'),

                        TextInput::make('stat_kegiatan')
                            ->label('Kegiatan Berjalan')
                            ->placeholder('Contoh: 10+')
                            ->maxLength(20)
                            ->helperText('Jumlah kegiatan yang sedang aktif berlangsung.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->height(36)
                    ->defaultImageUrl(url('/img/no-image.png')),

                Tables\Columns\TextColumn::make('nama_organisasi')
                    ->label('Nama Organisasi')
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->icon('heroicon-o-envelope'),

                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon')
                    ->icon('heroicon-o-phone'),

                // Indikator Discord aktif atau tidak
                Tables\Columns\IconColumn::make('discord_webhook')
                    ->label('Discord')
                    ->icon(fn ($state) => filled($state) ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn ($state) => filled($state) ? 'success' : 'gray')
                    ->tooltip(fn ($state) => filled($state) ? 'Discord aktif' : 'Discord belum dikonfigurasi'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->actions([
                EditAction::make()->label('Edit Pengaturan'),
            ])
            ->emptyStateIcon('heroicon-o-cog-6-tooth')
            ->emptyStateHeading('Pengaturan situs belum dikonfigurasi')
            ->emptyStateDescription('Tambahkan konfigurasi dasar situs untuk melengkapi tampilan website publik.');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengaturanSitus::route('/'),
            'edit'  => Pages\EditPengaturanSitus::route('/{record}/edit'),
        ];
    }
}
