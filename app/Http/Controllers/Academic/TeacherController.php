<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:120',
            'code'  => 'required|string|max:50|unique:teachers,code',
            'email' => 'nullable|email|max:120',
        ]);

        Teacher::create($request->only('name','code','email'));

        return redirect()->route('teachers.index')->with('ok', 'Docente creado.');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name'  => 'required|string|max:120',
            'code'  => 'required|string|max:50|unique:teachers,code,' . $teacher->id,
            'email' => 'nullable|email|max:120',
        ]);

        $teacher->update($request->only('name','code','email'));

        return redirect()->route('teachers.index')->with('ok', 'Docente actualizado.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return back()->with('ok', 'Docente eliminado.');
    }
}
