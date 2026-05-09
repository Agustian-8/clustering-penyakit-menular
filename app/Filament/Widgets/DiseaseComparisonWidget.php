<?php

namespace App\Filament\Widgets;

use App\Models\DBD;
use App\Models\Malaria;
use Filament\Widgets\ChartWidget;

class DiseaseComparisonWidget extends ChartWidget
{
    protected static ?string $heading = 'Perbandingan Kasus DBD vs Malaria';
    protected static ?string $maxHeight = '300px';
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $dbdTotal = DBD::sum('jumlah_kasus');
        $malariaTotal = Malaria::sum('jumlah_kasus');
        $dbdDeaths = DBD::sum('jumlah_kematian');
        $malariaPositif = Malaria::sum('positif_malaria');

        return [
            'datasets' => [
                [
                    'label' => 'Total Kasus',
                    'data' => [$dbdTotal, $malariaTotal],
                    'backgroundColor' => [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                    ],
                    'borderColor' => [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                    ],
                    'borderWidth' => 2,
                    'borderRadius' => 8,
                ],
                [
                    'label' => 'Kasus Kritis (Kematian/Positif)',
                    'data' => [$dbdDeaths, $malariaPositif],
                    'backgroundColor' => [
                        'rgba(255, 159, 64, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                    ],
                    'borderColor' => [
                        'rgba(255, 159, 64, 1)',
                        'rgba(75, 192, 192, 1)',
                    ],
                    'borderWidth' => 2,
                    'borderRadius' => 8,
                ],
            ],
            'labels' => ['Demam Berdarah (DBD)', 'Malaria'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
                'tooltip' => [
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'padding' => 12,
                    'cornerRadius' => 6,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(0, 0, 0, 0.1)',
                    ],
                ],
            ],
            'animation' => [
                'duration' => 800,
            ],
        ];
    }

    public function getDescription(): ?string
    {
        $dbdTotal = DBD::sum('jumlah_kasus');
        $malariaTotal = Malaria::sum('jumlah_kasus');
        
        // Format angka dengan pemisah ribuan
        $formattedDbd = number_format($dbdTotal, 0, ',', '.');
        $formattedMalaria = number_format($malariaTotal, 0, ',', '.');
        
        return "Perbandingan total kasus: DBD ({$formattedDbd}) vs Malaria ({$formattedMalaria})";
    }
}