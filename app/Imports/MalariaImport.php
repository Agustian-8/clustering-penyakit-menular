<?php

namespace App\Imports;

use App\Models\Malaria;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class MalariaImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Clean numeric values from Excel
        $cleanNumber = function ($value) {
            if (is_numeric($value)) return $value;
            return (int) preg_replace('/[^0-9]/', '', $value);
        };

        return new Malaria([
            'kabupaten_kota' => $row['kabupaten_kota'] ?? $row['kabupatenkota'] ?? null,
            'jumlah_puskesmas' => $cleanNumber($row['jumlah_puskesmas'] ?? $row['jumlahpuskesmas'] ?? 0),
            'jumlah_kasus' => $cleanNumber($row['jumlah_kasus'] ?? $row['jumlahkasus'] ?? 0),
            'mikroskopis' => $cleanNumber($row['mikroskopis'] ?? 0),
            'rapid_diagnostic_test' => $cleanNumber($row['rapid_diagnostic_test'] ?? $row['rapiddiagnostictest'] ?? 0),
            'positif_malaria' => $cleanNumber($row['positif_malaria'] ?? $row['positifmalaria'] ?? 0),
            'pengobatan_standar' => $cleanNumber($row['pengobatan_standar'] ?? $row['pengobatanstandar'] ?? 0),
        ]);
    }

    public function rules(): array
    {
        return [
            'kabupaten_kota' => 'required|string',
            'jumlah_puskesmas' => 'required|numeric|min:0',
            'jumlah_kasus' => 'required|numeric|min:0',
            'mikroskopis' => 'required|numeric|min:0',
            'rapid_diagnostic_test' => 'required|numeric|min:0',
            'positif_malaria' => 'required|numeric|min:0',
            'pengobatan_standar' => 'required|numeric|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'kabupaten_kota.required' => 'Kolom kabupaten/kota harus diisi',
            'jumlah_puskesmas.required' => 'Kolom jumlah puskesmas harus diisi',
            'jumlah_kasus.required' => 'Kolom jumlah kasus harus diisi',
        ];
    }
}