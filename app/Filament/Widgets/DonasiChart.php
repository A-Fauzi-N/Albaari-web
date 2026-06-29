<?php

namespace App\Filament\Widgets;

use App\Models\DonasiMasuk;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DonasiChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        return 'Grafik Donasi (6 Bulan Terakhir)';
    }

    protected function getMaxHeight(): ?string
    {
        return '300px';
    }

    protected function getData(): array
    {
        $months = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months->push([
                'label'       => $month->translatedFormat('M Y'),
                'total_masuk' => DonasiMasuk::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'total_valid' => DonasiMasuk::where('status', 'valid')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ]);
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Total Donasi Masuk',
                    'data'            => $months->pluck('total_masuk')->toArray(),
                    'borderColor'     => '#01B3AA',
                    'backgroundColor' => 'rgba(1, 179, 170, 0.1)',
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
                [
                    'label'           => 'Donasi Valid',
                    'data'            => $months->pluck('total_valid')->toArray(),
                    'borderColor'     => '#E88F32',
                    'backgroundColor' => 'rgba(232, 143, 50, 0.1)',
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $months->pluck('label')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}