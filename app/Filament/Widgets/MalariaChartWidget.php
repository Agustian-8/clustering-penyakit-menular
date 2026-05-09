<?php

namespace App\Filament\Widgets;

use App\Models\Malaria;
use Filament\Widgets\ChartWidget;

class MalariaChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Data Malaria';
    protected static ?string $maxHeight = '400px';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Malaria::orderBy('kabupaten_kota')->get();

        $terdugaData = $data->pluck('jumlah_kasus')->toArray();
        $positifData = $data->pluck('positif_malaria')->toArray();
        $labels = $data->pluck('kabupaten_kota')->toArray();

        // Hitung rasio positif
        $rasioData = [];
        foreach ($terdugaData as $index => $terduga) {
            $rasioData[] = $terduga > 0 ? round(($positifData[$index] / $terduga) * 100, 1) : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kasus Terduga',
                    'data' => $terdugaData,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.7)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 2,
                    'borderRadius' => 4,
                    'barPercentage' => 0.6,
                ],
                [
                    'label' => 'Kasus Positif',
                    'data' => $positifData,
                    'backgroundColor' => 'rgba(255, 99, 132, 0.7)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 2,
                    'borderRadius' => 4,
                    'barPercentage' => 0.6,
                ],
                [
                    'label' => 'Rasio Positif (%)',
                    'data' => $rasioData,
                    'type' => 'line',
                    'backgroundColor' => 'rgba(75, 192, 192, 0.1)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'borderWidth' => 3,
                    'borderDash' => [5, 5],
                    'tension' => 0.4,
                    'yAxisID' => 'y1',
                    'pointStyle' => 'circle',
                    'pointRadius' => 5,
                    'pointHoverRadius' => 7,
                ],
            ],
            'labels' => $labels,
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
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                        'font' => [
                            'size' => 12,
                        ]
                    ]
                ],
                'tooltip' => [
                    'mode' => 'index',
                    'intersect' => false,
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'titleFont' => [
                        'size' => 13,
                    ],
                    'bodyFont' => [
                        'size' => 12,
                    ],
                    'padding' => 12,
                    'cornerRadius' => 6,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'maxRotation' => 45,
                        'minRotation' => 45,
                        'font' => [
                            'size' => 11,
                        ]
                    ]
                ],
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(0, 0, 0, 0.1)',
                    ],
                    'ticks' => [
                        'precision' => 0,
                    ],
                    'title' => [
                        'display' => true,
                        'text' => 'Jumlah Kasus',
                    ]
                ],
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'beginAtZero' => true,
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                    'ticks' => [
                        'callback' => 'function(value) { return value + "%"; }'
                    ],
                    'title' => [
                        'display' => true,
                        'text' => 'Rasio Positif (%)',
                    ]
                ],
            ],
            'animation' => [
                'duration' => 1000,
                'easing' => 'easeOutQuart',
            ],
        ];
    }

    public function getDescription(): ?string
    {
        $data = Malaria::all();
        $totalTerduga = $data->sum('jumlah_kasus');
        $totalPositif = $data->sum('positif_malaria');
        $rasio = $totalTerduga > 0 ? round(($totalPositif / $totalTerduga) * 100, 1) : 0;
        
        // Format angka dengan pemisah ribuan
        $formattedTerduga = number_format($totalTerduga, 0, ',', '.');
        $formattedPositif = number_format($totalPositif, 0, ',', '.');
        
        return "{$formattedTerduga} kasus terduga, {$formattedPositif} positif ({$rasio}% rasio positif)";
    }
}