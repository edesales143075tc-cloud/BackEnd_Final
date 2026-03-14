<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolDay extends Model
{
    protected $fillable = [
        'date', 'type', 'label',
        'students_present', 'students_absent', 'attendance_rate',
    ];

    protected $casts = ['date' => 'date'];
}