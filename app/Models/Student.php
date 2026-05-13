<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'marks', 'attendance', 'course'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function getTotalMarksAttribute()
    {
        return $this->courses->sum('marks');
    }
}
