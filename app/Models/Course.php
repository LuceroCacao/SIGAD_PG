<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    // Columnas reales en tu BD (en español)
    protected $fillable = [
        'codigo',   // string
        'nombre',   // string
        'grade_id', // FK a grades.id
        'jornada',  // nullable string
        'ciclo',    // nullable string
        'anio',     // nullable int
    ];

    /* Relaciones */
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function teachers()
    {
        // Pivot: course_teacher (course_id, teacher_id)
        return $this->belongsToMany(Teacher::class, 'course_teacher', 'course_id', 'teacher_id')
            ->withTimestamps();
    }

    public function students()
    {
        // Pivot: course_student (course_id, student_id)
        return $this->belongsToMany(Student::class, 'course_student', 'course_id', 'student_id')
            ->withTimestamps();
    }
}
