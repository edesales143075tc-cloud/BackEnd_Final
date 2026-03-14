<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'name', 'department', 'units', 'instructor', 'slots'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function getEnrolledCountAttribute(): int
    {
        return $this->students()->where('status', 'active')->count();
    }
}