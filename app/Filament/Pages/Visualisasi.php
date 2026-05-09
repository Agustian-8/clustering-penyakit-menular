<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Filament\Widgets\DbdChartWidget;
use App\Filament\Widgets\MalariaChartWidget;
use App\Filament\Widgets\DiseaseComparisonWidget;

class Visualisasi extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';

    protected static string $view = 'filament.pages.visualisasi';
    
    protected static ?string $navigationLabel = 'Visualisasi';

    protected static ?string $title = 'Visualisasi Data Penyakit';

    protected static ?string $navigationGroup = 'Analisis Data';

    protected static ?int $navigationSort = 5;

    protected function getHeaderWidgets(): array
    {
        return [
            DiseaseComparisonWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            DbdChartWidget::class,
            MalariaChartWidget::class,
        ];
    }

    // PERBAIKAN: Method harus public
    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }

    // PERBAIKAN: Method harus public
    public function getFooterWidgetsColumns(): int | array
    {
        return 2;
    }
}