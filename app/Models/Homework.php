<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    // Por si acaso, fuerza el nombre de la tabla correcta
    protected $table = 'homeworks';

    protected $fillable = [
        'course_id', 'student_id', 'teacher_id', 'date', 'status', 'note'
    ];

    public function course(){ return $this->belongsTo(Course::class); }
    public function student(){ return $this->belongsTo(Student::class); }
    public function teacher(){ return $this->belongsTo(Teacher::class); }
}
