<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'marks', 'student_id'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}