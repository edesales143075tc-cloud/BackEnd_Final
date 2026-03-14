<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id', 'first_name', 'last_name', 'email',
        'gender', 'birthdate', 'address', 'course_id',
        'year_level', 'status', 'enrolled_at',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}