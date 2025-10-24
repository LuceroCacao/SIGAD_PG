<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class ReportsController extends Controller
{
    /**
     * Pantalla "Prueba de Reportes"
     */
    public function index(Request $request): View
    {
        // OJO: la columna es 'nombre' (SIN espacio)
        $grades = Grade::query()
            ->select(['id', 'nombre', 'seccion', 'nivel'])
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->orderBy('seccion')
            ->get();

        $initialGradeId = (string) (
            old('grade_id') ??
            $request->query('grade_id') ??
            ($grades->first()->id ?? '')
        );

        return view('reports.test', [
            'grades'          => $grades,
            'initialGradeId'  => $initialGradeId,
        ]);
    }
}
