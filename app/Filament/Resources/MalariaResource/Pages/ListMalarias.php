<?php

namespace App\Filament\Resources\MalariaResource\Pages;

use App\Filament\Resources\MalariaResource;
use App\Imports\MalariaImport;
use App\Exports\MalariaExport;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Forms;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ListMalarias extends ListRecords
{
    protected static string $resource = MalariaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->icon('heroicon-o-plus'),
            
            Actions\Action::make('import')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->modalHeading('Import Data Malaria')
                ->modalDescription('Unggah file Excel berformat .xlsx atau .xls')
                ->modalIcon('heroicon-o-document-chart-bar')
                ->action(function (array $data): void {
                    try {
                        $import = new MalariaImport;
                        Excel::import($import, $data['file']);
                        
                        Notification::make()
                            ->title('Import Berhasil! 🎉')
                            ->body('Data Malaria berhasil diimport ke sistem.')
                            ->success()
                            ->duration(5000)
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import Gagal 😔')
                            ->body('Terjadi kesalahan: ' . $e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                })
                ->form([
                    Forms\Components\FileUpload::make('file')
                        ->label('File Excel')
                        ->acceptedFileTypes([
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                        ])
                        ->required()
                        ->disk('local')
                        ->directory('imports')
                        ->helperText('Format: .xlsx atau .xls. Pastikan kolom sesuai template.')
                        ->maxSize(10240),
                ])
                ->slideOver(),
            
            Actions\Action::make('export')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function (): BinaryFileResponse {
                    $fileName = 'data_malaria_' . date('Y_m_d_His') . '.xlsx';
                    
                    return Excel::download(new MalariaExport, $fileName);
                })
                ->after(function () {
                    Notification::make()
                        ->title('Export Berhasil!')
                        ->body('File Excel berhasil didownload.')
                        ->success()
                        ->send();
                }),
        ];
    }
}