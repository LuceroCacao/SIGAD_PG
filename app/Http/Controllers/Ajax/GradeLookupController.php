<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class GradeLookupController extends Controller
{
    public function courses(int $grade) {
        return response()->json(
          \App\Models\Course::select(['id','nombre','grade_id'])
            ->where('grade_id',$grade)->orderBy('nombre')
            ->get()->map(fn($c)=>['id'=>$c->id,'nombre'=>$c->nombre])
        );
      }
      
      public function students(int $grade) {
        return response()->json(
          \App\Models\Student::selectRaw('id, name AS nombre, grade_id')
            ->where('grade_id',$grade)->orderBy('nombre')
            ->get()->map(fn($s)=>['id'=>$s->id,'nombre'=>$s->nombre])
        );
      }
      
}
