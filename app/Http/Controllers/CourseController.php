<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $req) {
        $q = Course::with('teacher');
        if ($s = $req->query('search')) {
            $q->where(fn($w)=>$w->where('title','like',"%$s%")
                ->orWhere('code','like',"%$s%"));
        }
        return response()->json($q->orderBy('id','desc')->paginate((int)$req->query('per_page',10)));
    }

    public function store(Request $req) {
        $data = $req->validate([
            'code'=>['required','string','max:50','unique:courses,code'],
            'title'=>['required','string','max:160'],
            'teacher_id'=>['nullable','exists:teachers,id'],
            'credits'=>['nullable','integer','min:1','max:10'],
        ]);
        return response()->json(Course::create($data)->load('teacher'), 201);
    }

    public function show(Course $course) { return response()->json($course->load('teacher')); }

    public function update(Request $req, Course $course) {
        $data = $req->validate([
            'code'=>['sometimes','string','max:50', Rule::unique('courses','code')->ignore($course->id)],
            'title'=>['sometimes','string','max:160'],
            'teacher_id'=>['nullable','exists:teachers,id'],
            'credits'=>['nullable','integer','min:1','max:10'],
        ]);
        $course->update($data);
        return response()->json($course->load('teacher'));
    }

    public function destroy(Course $course) {
        $course->delete();
        return response()->json(['deleted'=>true]);
    }
}
