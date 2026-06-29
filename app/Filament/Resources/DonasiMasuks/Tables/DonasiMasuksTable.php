<?php

namespace App\Filament\Resources\DonasiMasuks\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DonasiMasuksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('bukti_transfer')
                    ->label('Bukti')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(url('/img/no-image.png'))
                    ->size(40),

                TextColumn::make('nama_donatur')
                    ->label('Donatur')
                    ->description(fn ($record) => $record->user?->name ? 'Akun: ' . $record->user->name : 'Tanpa akun')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->placeholder('(Tidak diketahui)'),

                TextColumn::make('jenisDonasi.nama_jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('kegiatan.nama_kegiatan')
                    ->label('Tujuan Kegiatan')
                    ->placeholder('—')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(),

                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('IDR', true)
                    ->sortable()
                    ->placeholder('—')
                    ->color('success'),

                TextColumn::make('nama_barang')
                    ->label('Barang')
                    ->description(fn ($record) => $record->jumlah ? 'Jumlah: ' . $record->jumlah : null)
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending'  => 'Menunggu',
                        'valid'    => 'Valid',
                        'ditolak'  => 'Ditolak',
                        default    => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending'  => 'warning',
                        'valid'    => 'success',
                        'ditolak'  => 'danger',
                        default    => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pending'  => 'heroicon-o-clock',
                        'valid'    => 'heroicon-o-check-circle',
                        'ditolak'  => 'heroicon-o-x-circle',
                        default    => 'heroicon-o-question-mark-circle',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->description(fn ($record) => $record->created_at?->format('H:i'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending'  => 'Menunggu Verifikasi',
                        'valid'    => 'Valid / Diterima',
                        'ditolak'  => 'Ditolak',
                    ])
                    ->placeholder('Semua Status'),

                SelectFilter::make('jenis_donasi_id')
                    ->label('Jenis Donasi')
                    ->relationship('jenisDonasi', 'nama_jenis')
                    ->placeholder('Semua Jenis'),

                SelectFilter::make('kegiatan_id')
                    ->label('Kegiatan')
                    ->relationship('kegiatan', 'nama_kegiatan')
                    ->placeholder('Semua Kegiatan'),

                TrashedFilter::make(),
            ])
            ->actions([
                EditAction::make()->label('Edit'),
                Action::make('download_bukti')
                    ->label('Download Bukti')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->visible(fn ($record) => filled($record->bukti_transfer))
                    ->url(fn ($record) => Storage::disk('public')->url($record->bukti_transfer))
                    ->openUrlInNewTab(),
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
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->emptyStateIcon('heroicon-o-inbox')
            ->emptyStateHeading('Belum ada data donasi masuk')
            ->emptyStateDescription('Data donasi yang diterima akan muncul di sini.');
    }
}
