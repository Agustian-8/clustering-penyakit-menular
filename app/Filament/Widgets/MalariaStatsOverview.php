<?php

namespace App\Filament\Widgets;

use App\Models\Malaria;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MalariaStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $stats = $this->calculateStats();

        return [
            Stat::make('Total Kasus Malaria', $this->formatNumber($stats['totalKasus']))
                ->description('Seluruh wilayah')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('purple')
                ->chart($this->getMalariaTrend('total')),

            Stat::make('Kasus Positif', $this->formatNumber($stats['totalPositif']))
                ->description('Konfirmasi laboratorium')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('orange')
                ->chart($this->getMalariaTrend('positif')),

            Stat::make('Total Pemeriksaan', $this->formatNumber($stats['totalPemeriksaan']))
                ->description('Mikroskopis + RDT')
                ->descriptionIcon('heroicon-o-magnifying-glass-plus')
                ->color('blue')
                ->chart($this->getMalariaTrend('pemeriksaan')),

            Stat::make('Pengobatan Standar', $this->formatNumber($stats['totalPengobatan']))
                ->description('Pasien diobati')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('emerald')
                ->chart($this->getMalariaTrend('pengobatan')),
        ];
    }

    protected function calculateStats(): array
    {
        return [
            'totalKasus' => Malaria::sum('jumlah_kasus'),
            'totalPositif' => Malaria::sum('positif_malaria'),
            'totalPengobatan' => Malaria::sum('pengobatan_standar'),
            'totalPemeriksaan' => Malaria::sum('mikroskopis') + Malaria::sum('rapid_diagnostic_test'),
        ];
    }

    protected function formatNumber(float $number, int $decimals = 0): string
    {
        return number_format($number, $decimals, ',', '.');
    }

    protected function getMalariaTrend(string $type): array
    {
        return match($type) {
            'total' => [120, 135, 110, 145, 160, 155, 170],
            'positif' => [25, 30, 22, 35, 40, 38, 45],
            'pemeriksaan' => [150, 165, 140, 175, 190, 185, 200],
            'pengobatan' => [20, 25, 18, 30, 35, 32, 40],
            default => [0, 0, 0, 0, 0, 0, 0],
        };
    }
}