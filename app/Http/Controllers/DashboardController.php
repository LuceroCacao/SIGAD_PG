<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $metrics = [
            'alumnos' => 642,
            'docentes' => 38,
            'cursos'   => 128,
            'avisos'   => 4,
        ];

        $logs = [
            ['fecha'=>'18/10/2025 10:12','usuario'=>'C. Pérez','accion'=>'Carga de notas 4º Bach.','estado'=>'OK'],
            ['fecha'=>'18/10/2025 09:44','usuario'=>'S. Ixchop','accion'=>'Registro de alumno nuevo','estado'=>'En proceso'],
            ['fecha'=>'17/10/2025 16:20','usuario'=>'M. Cacao','accion'=>'Edición de curso T.A.C.','estado'=>'OK'],
            ['fecha'=>'17/10/2025 15:05','usuario'=>'A. Sierra','accion'=>'Error de sincronización SIRE','estado'=>'Error'],
        ];

        return view('dashboard', compact('metrics', 'logs'));
    }
}
