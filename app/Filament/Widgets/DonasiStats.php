<?php

namespace App\Filament\Widgets;

use App\Models\DonasiMasuk;
use App\Models\DonasiKeluar;
use App\Models\Kegiatan;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DonasiStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalDonasi   = DonasiMasuk::count();
        $donasiValid   = DonasiMasuk::where('status', 'valid')->count();
        $donasiPending = DonasiMasuk::where('status', 'pending')->count();
        $donasiDitolak = DonasiMasuk::where('status', 'ditolak')->count();
        $totalKegiatan = Kegiatan::count();
        $totalNominal  = DonasiMasuk::where('status', 'valid')->sum('nominal');
        $totalKeluar   = DonasiKeluar::sum('jumlah');
        $saldo = max(0, $totalNominal - $totalKeluar);
        $totalDonatur  = User::where('role', 'donatur')->count();

        return [
            Stat::make('Total Donasi Masuk', $totalDonasi)
                ->description('Semua donasi yang diterima')
                ->descriptionIcon('heroicon-o-inbox-arrow-down')
                ->color('info')
                ->chart([4, 6, 5, 8, 7, $totalDonasi]),

            Stat::make('Donasi Terverifikasi', $donasiValid)
                ->description('Donasi yang sudah valid')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('success')
                ->chart([2, 4, 3, 5, 4, $donasiValid]),

            Stat::make('Menunggu Verifikasi', $donasiPending)
                ->description('Perlu ditinjau segera')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning')
                ->chart([1, 2, 3, 2, 1, $donasiPending]),

            Stat::make('Total Kegiatan', $totalKegiatan)
                ->description('Program sosial aktif')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('primary')
                ->chart([1, 2, 2, 3, 3, $totalKegiatan]),

            Stat::make('Total Nominal Valid', 'Rp ' . number_format($totalNominal, 0, ',', '.'))
                ->description('Donasi uang terverifikasi')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Total Disalurkan', 'Rp ' . number_format($totalKeluar, 0, ',', '.'))
                ->description('Dana yang sudah disalurkan')
                ->descriptionIcon('heroicon-o-arrow-up-tray')
                ->color('info'),

            Stat::make('Total Donatur', $totalDonatur)
                ->description('Pengguna dengan peran donatur')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

            Stat::make('Donasi Ditolak', $donasiDitolak)
                ->description('Donasi yang tidak valid')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
            Stat::make('Saldo Tersedia', 'Rp ' . number_format($saldo, 0, ',', '.'))
                ->description('Total masuk dikurangi yang disalurkan')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color($saldo > 0 ? 'success' : 'warning'),
        ];
    }
}