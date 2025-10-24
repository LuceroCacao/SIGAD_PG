<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $req) {
        $q = Teacher::query();
        if ($s = $req->query('search')) {
            $q->where(fn($w)=>$w->where('name','like',"%$s%")
                ->orWhere('code','like',"%$s%")
                ->orWhere('email','like',"%$s%")
                ->orWhere('department','like',"%$s%"));
        }
        return response()->json($q->orderBy('id','desc')->paginate((int)$req->query('per_page',10)));
    }

    public function store(Request $req) {
        $data = $req->validate([
            'code'=>['required','string','max:50','unique:teachers,code'],
            'name'=>['required','string','max:120'],
            'email'=>['required','email','unique:teachers,email'],
            'department'=>['nullable','string','max:120'],
        ]);
        return response()->json(Teacher::create($data), 201);
    }

    public function show(Teacher $teacher) { return response()->json($teacher); }

    public function update(Request $req, Teacher $teacher) {
        $data = $req->validate([
            'code'=>['sometimes','string','max:50', Rule::unique('teachers','code')->ignore($teacher->id)],
            'name'=>['sometimes','string','max:120'],
            'email'=>['sometimes','email', Rule::unique('teachers','email')->ignore($teacher->id)],
            'department'=>['nullable','string','max:120'],
        ]);
        $teacher->update($data);
        return response()->json($teacher);
    }

    public function destroy(Teacher $teacher) {
        $teacher->delete();
        return response()->json(['deleted'=>true]);
    }
}
