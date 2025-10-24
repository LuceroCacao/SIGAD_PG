<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function index(Request $req) {
        $q = Assignment::with(['course','student']);
        if ($s = $req->query('search')) {
            $q->where('term','like',"%$s%");
        }
        if ($cid = $req->query('course_id'))  $q->where('course_id',$cid);
        if ($sid = $req->query('student_id')) $q->where('student_id',$sid);

        return response()->json($q->orderBy('id','desc')->paginate((int)$req->query('per_page',10)));
    }

    public function store(Request $req) {
        $data = $req->validate([
            'course_id'=>['required','exists:courses,id'],
            'student_id'=>['required','exists:students,id'],
            'term'=>['required','string','max:20'],
            'grade'=>['nullable','numeric','min:0','max:100'],
        ]);
        $a = Assignment::create($data);
        return response()->json($a->load(['course','student']), 201);
    }

    public function show(Assignment $assignment) {
        return response()->json($assignment->load(['course','student']));
    }

    public function update(Request $req, Assignment $assignment) {
        $data = $req->validate([
            'course_id'=>['sometimes','exists:courses,id'],
            'student_id'=>['sometimes','exists:students,id'],
            'term'=>['sometimes','string','max:20'],
            'grade'=>['nullable','numeric','min:0','max:100'],
        ]);
        $assignment->update($data);
        return response()->json($assignment->load(['course','student']));
    }

    public function destroy(Assignment $assignment) {
        $assignment->delete();
        return response()->json(['deleted'=>true]);
    }
}
