<?php

namespace App\Filament\Widgets;

use App\Models\DBD;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DBDStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $stats = $this->calculateStats();

        return [
            Stat::make('Total Kasus DBD', $this->formatNumber($stats['totalKasus']))
                ->description('Seluruh wilayah')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('danger')
                ->descriptionColor('primary')
                ->chart($this->getTrendData('kasus')),

            Stat::make('Total Kematian', $this->formatNumber($stats['totalKematian']))
                ->description('Kasus fatal')
                ->descriptionIcon('heroicon-o-heart')
                ->color('gray')
                ->descriptionColor('danger')
                ->chart($this->getTrendData('kematian')),

            Stat::make('Rata-rata Kasus', $this->formatNumber($stats['rataRataKasus'], 1))
                ->description("Dari {$stats['wilayahTerdampak']} wilayah")
                ->descriptionIcon('heroicon-o-map-pin')
                ->color('warning')
                ->chart($this->getTrendData('rata_rata')),

            Stat::make('Wilayah Tertinggi', $stats['wilayahMaxKasus'])
                ->description($stats['maxKasusFormatted'] . ' kasus')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success')
                ->chart($this->getTrendData('wilayah')),
        ];
    }

    protected function calculateStats(): array
    {
        $totalKasus = DBD::sum('jumlah_kasus');
        $totalKematian = DBD::sum('jumlah_kematian');
        $rataRataKasus = DBD::avg('jumlah_kasus');
        $wilayahTerdampak = DBD::count();
        $maxKasus = DBD::max('jumlah_kasus');
        $wilayahMaxKasus = DBD::where('jumlah_kasus', $maxKasus)->first();

        return [
            'totalKasus' => $totalKasus,
            'totalKematian' => $totalKematian,
            'rataRataKasus' => $rataRataKasus,
            'wilayahTerdampak' => $wilayahTerdampak,
            'maxKasus' => $maxKasus,
            'wilayahMaxKasus' => $wilayahMaxKasus ? $wilayahMaxKasus->kabupaten_kota : 'Tidak ada data',
            'maxKasusFormatted' => $maxKasus ? number_format($maxKasus, 0, ',', '.') : '0',
        ];
    }

    protected function formatNumber(float $number, int $decimals = 0): string
    {
        return number_format($number, $decimals, ',', '.');
    }

    protected function getTrendData(string $type): array
    {
        // Data trend sederhana untuk visualisasi
        return match($type) {
            'kasus' => [65, 78, 60, 79, 82, 75, 90],
            'kematian' => [2, 3, 1, 4, 3, 2, 1],
            'rata_rata' => [12, 15, 11, 16, 14, 13, 15],
            'wilayah' => [8, 10, 12, 15, 18, 20, 25],
            default => [0, 0, 0, 0, 0, 0, 0],
        };
    }
}