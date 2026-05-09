<?php

namespace App\Exports;

use App\Models\Malaria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MalariaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $records;

    public function __construct($records = null)
    {
        $this->records = $records;
    }

    public function collection()
    {
        if ($this->records) {
            return $this->records;
        }
        
        return Malaria::all();
    }

    public function headings(): array
    {
        return [
            'KABUPATEN/KOTA',
            'JUMLAH PUSKESMAS',
            'JUMLAH KASUS MALARIA',
            'PEMERIKSAAN MIKROSKOPIS',
            'RAPID DIAGNOSTIC TEST',
            'POSITIF MALARIA',
            'PENGOBATAN STANDAR',
            'TANGGAL DIBUAT',
            'TANGGAL DIPERBARUI'
        ];
    }

    public function map($malaria): array
    {
        return [
            $malaria->kabupaten_kota,
            $malaria->jumlah_puskesmas,
            $malaria->jumlah_kasus,
            $malaria->mikroskopis,
            $malaria->rapid_diagnostic_test,
            $malaria->positif_malaria,
            $malaria->pengobatan_standar,
            $malaria->created_at->format('d/m/Y H:i'),
            $malaria->updated_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['rgb' => '2D5B8A']
                ]
            ],
            
            // Style for data rows
            'A2:I' . ($sheet->getHighestRow()) => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'DATA_MALARIA';
    }
}