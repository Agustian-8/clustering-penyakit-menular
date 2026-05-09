<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;
use App\Filament\Widgets\DBDStatsOverview;
use App\Filament\Widgets\MalariaStatsOverview;
// Pastikan widget Akses Cepat di-import di sini.
use App\Filament\Widgets\QuickAccessWidget;

class Dashboard extends BaseDashboard
{
    /**
     * Metode ini mengembalikan array widget yang akan ditampilkan
     * di bagian header (atas) halaman dasbor.
     *
     * @return array<class-string<\Filament\Widgets\Widget> | \Filament\Widgets\WidgetConfiguration>
     */
    public function getHeaderWidgets(): array
    {
        return [
            AccountWidget::class,
            DBDStatsOverview::class,
            MalariaStatsOverview::class,
        ];
    }

    /**
     * Metode ini mengembalikan array widget yang akan ditampilkan
     * di bagian konten utama halaman dasbor, di bawah header.
     *
     * @return array<class-string<\Filament\Widgets\Widget> | \Filament\Widgets\WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return [
            // Daftarkan QuickAccessWidget di sini agar muncul di bawah statistik.
            QuickAccessWidget::class,
        ];
    }
}

