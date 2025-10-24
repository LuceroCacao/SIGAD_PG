<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements OnEachRow, WithHeadingRow
{
    public function onRow(Row $row)
    {
        $r = array_change_key_case($row->toArray(), CASE_LOWER);

        $name = $r['name'] ?? $r['nombre'] ?? null;
        $code = $r['personal_code'] ?? $r['codigo_personal'] ?? $r['codigo'] ?? null;

        if (!$name || !$code) {
            return; // saltar filas incompletas
        }

        Student::updateOrCreate(
            ['personal_code' => (string) $code],
            ['name' => trim($name)]
        );
    }
}
