<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRecitation extends Model
{
    protected $guarded = [];
    protected $table = "student_recitation";
    // public function lessons()
    // {
    //     return $this->hasMany(Lesson::class, 'lesson_id');
    // }
    // public function students()
    // {
    //     return $this->hasMany(Student::class, 'student_id');
    // }
    // public function courses()
    // {
    //     return $this->hasMany(Course::class);
    // }

    public function students()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function lessons()
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    public function courses()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }


protected $casts = [
    'recitation_per_page' => 'array',
    'homework' => 'array',
];
}
