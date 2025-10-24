<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use App\Imports\StudentsImport;
use App\Models\Student;
use App\Models\Grade;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query()->latest();

        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($s) use ($q) {
                $s->where('name', 'like', "%{$q}%")
                  ->orWhere('personal_code', 'like', "%{$q}%");
            });
        }

        $students = $query->paginate(10)->withQueryString();
        $grades   = Grade::orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->get();

        return view('students.index', compact('students','grades'));
    }

    public function create()
    {
        $grades = Grade::orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->get();
        $student = new Student();
        return view('students.create', compact('grades','student'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:120',
            'personal_code' => 'required|string|max:50|unique:students,personal_code',
            'grade_id'      => 'nullable|exists:grades,id',
        ]);

        Student::create($request->only('name','personal_code','grade_id'));

        return redirect()->route('students.index')->with('ok','Estudiante creado.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $grades = Grade::orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->get();
        return view('students.edit', compact('student','grades'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'          => 'required|string|max:120',
            'personal_code' => 'required|string|max:50|unique:students,personal_code,' . $student->id,
            'grade_id'      => 'nullable|exists:grades,id',
        ]);

        $student->update($request->only('name','personal_code','grade_id'));

        return redirect()->route('students.index')->with('ok','Estudiante actualizado.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('ok','Estudiante eliminado.');
    }

    // -------- Importar desde Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required','file','mimes:xlsx,xls'],
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('file'));
            return back()->with('ok', 'Estudiantes importados correctamente.');
        } catch (\Throwable $e) {
            Log::error('Import students failed: '.$e->getMessage());
            return back()->with('error', 'No se pudo importar el archivo. Verifica el formato.');
        }
    }

    // -------- Descargar plantilla XLSX (encabezados correctos)
    public function template()
    {
        $export = new class implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
            public function array(): array { return []; }
            public function headings(): array { return ['name','personal_code']; }
        };

        return Excel::download($export, 'plantilla_estudiantes.xlsx', ExcelFormat::XLSX);
    }
}
