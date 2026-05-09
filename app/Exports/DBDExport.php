<?php

namespace App\Exports;

use App\Models\DBD;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DBDExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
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
        
        return DBD::all();
    }

    public function headings(): array
    {
        return [
            'KABUPATEN/KOTA',
            'JUMLAH PUSKESMAS',
            'JUMLAH KASUS DBD',
            'JUMLAH KEMATIAN',
            'TANGGAL DIBUAT',
            'TANGGAL DIPERBARUI'
        ];
    }

    public function map($dbd): array
    {
        return [
            $dbd->kabupaten_kota,
            $dbd->jumlah_puskesmas,
            $dbd->jumlah_kasus,
            $dbd->jumlah_kematian,
            $dbd->created_at->format('d/m/Y H:i'),
            $dbd->updated_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['rgb' => '2D5B8A']
                ]
            ],
            
            'A2:F' . ($sheet->getHighestRow()) => [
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
        return 'DATA_DBD';
    }
}