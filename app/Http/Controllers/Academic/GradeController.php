<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::orderBy('nivel')->orderBy('nombre')->orderBy('seccion')->paginate(10);
        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        return view('grades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'nivel'  => 'nullable|string|max:50',
            'seccion'=> 'nullable|string|max:10',
        ]);

        Grade::create($request->only('nombre','nivel','seccion'));

        return redirect()->route('grades.index')->with('ok','Grado creado.');
    }

    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'nivel'  => 'nullable|string|max:50',
            'seccion'=> 'nullable|string|max:10',
        ]);

        $grade->update($request->only('nombre','nivel','seccion'));

        return redirect()->route('grades.index')->with('ok','Grado actualizado.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('ok','Grado eliminado.');
    }
}
