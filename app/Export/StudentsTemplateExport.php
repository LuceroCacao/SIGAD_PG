<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        // Encabezados que acepta el import
        return ['personal_code', 'name', 'grade_code (opcional)'];
    }

    public function array(): array
    {
        // Ejemplos (puedes dejar vacío si prefieres)
        return [
            ['STU001', 'Bá Chub, Jairo Roberto', 'M01'],
            ['STU002', 'Batz Juc, Cristian Anthony', 'M02'],
        ];
    }
}
