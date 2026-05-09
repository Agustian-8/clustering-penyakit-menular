<?php

namespace App\Filament\Widgets;

use App\Models\DBD;
use Filament\Widgets\ChartWidget;

class DbdChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Data Demam Berdarah Dengue (DBD)';
    protected static ?string $maxHeight = '400px';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = DBD::orderBy('kabupaten_kota')->get();
        
        $kasusData = $data->pluck('jumlah_kasus')->toArray();
        $kematianData = $data->pluck('jumlah_kematian')->toArray();
        $labels = $data->pluck('kabupaten_kota')->toArray();

        // Generate warna yang dinamis
        $backgroundColors = [];
        $borderColors = [];
        
        foreach ($kasusData as $index => $value) {
            $hue = ($index * 30) % 360;
            $backgroundColors[] = "hsla({$hue}, 70%, 65%, 0.7)";
            $borderColors[] = "hsl({$hue}, 70%, 50%)";
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kasus DBD',
                    'data' => $kasusData,
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $borderColors,
                    'borderWidth' => 2,
                    'borderRadius' => 4,
                    'barPercentage' => 0.7,
                ],
                [
                    'label' => 'Jumlah Kematian',
                    'data' => $kematianData,
                    'type' => 'line',
                    'backgroundColor' => 'rgba(255, 99, 132, 0.1)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'pointBackgroundColor' => 'rgba(255, 99, 132, 1)',
                    'pointBorderColor' => '#fff',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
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
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'titleFont' => [
                        'size' => 13,
                    ],
                    'bodyFont' => [
                        'size' => 12,
                    ],
                    'padding' => 12,
                    'cornerRadius' => 6,
                    'displayColors' => true,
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
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(0, 0, 0, 0.1)',
                    ],
                    'ticks' => [
                        'precision' => 0,
                        'font' => [
                            'size' => 11,
                        ]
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
        $data = DBD::all();
        $totalKasus = $data->sum('jumlah_kasus');
        $totalKematian = $data->sum('jumlah_kematian');
        
        // Format angka dengan pemisah ribuan
        $formattedKasus = number_format($totalKasus, 0, ',', '.');
        $formattedKematian = number_format($totalKematian, 0, ',', '.');
        
        return "Total {$formattedKasus} kasus DBD dengan {$formattedKematian} kematian";
    }
}