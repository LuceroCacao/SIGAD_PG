<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Campos reales en la tabla
    protected $fillable = [
        'carnet',
        'name',
        'personal_code',
        'grade_id',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class)
            ->withPivot(['teacher_id','year'])
            ->withTimestamps();
    }
}
