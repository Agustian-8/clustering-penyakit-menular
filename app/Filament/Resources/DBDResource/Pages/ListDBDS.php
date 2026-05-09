<?php

namespace App\Filament\Resources\DBDResource\Pages;

use App\Filament\Resources\DBDResource;
use App\Imports\DBDImport;
use App\Exports\DBDExport;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Forms;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ListDBDS extends ListRecords
{
    protected static string $resource = DBDResource::class;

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
                ->modalHeading('Import Data DBD')
                ->modalDescription('Unggah file Excel berformat .xlsx atau .xls')
                ->modalIcon('heroicon-o-document-chart-bar')
                ->action(function (array $data): void {
                    try {
                        $import = new DBDImport;
                        Excel::import($import, $data['file']);
                        
                        Notification::make()
                            ->title('Import Berhasil! 🎉')
                            ->body('Data DBD berhasil diimport ke sistem.')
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
                    $fileName = 'data_dbd_' . date('Y_m_d_His') . '.xlsx';
                    
                    return Excel::download(new DBDExport, $fileName);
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