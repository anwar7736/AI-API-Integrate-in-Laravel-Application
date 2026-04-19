<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AIReportExport implements FromArray, WithHeadings, WithStyles
{
    protected $data;

    public function __construct($data)
    {
        // Convert stdClass to associative array
        $this->data = array_map(function ($item) {
            return (array) $item;
        }, $data);
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        if (empty($this->data)) {
            return [];
        }

        // Convert snake_case → "Ucfirst Words"
        return array_map(function ($key) {
            $key = str_replace('_', ' ', $key);
            return ucwords($key);
        }, array_keys($this->data[0]));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]] // Bold header row
        ];
    }
}


