<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount(['students as enrolled' => fn($q) =>
            $q->where('status', 'active')
        ])->get();

        return response()->json($courses);
    }

    public function distribution()
    {
        $data = Course::withCount(['students as enrolled' => fn($q) =>
            $q->where('status', 'active')
        ])
        ->get()
        ->groupBy('department')
        ->map(fn($courses, $dept) => [
            'name'     => $dept,
            'students'  => $courses->sum('enrolled'),
        ])
        ->values();

        return response()->json($data);
    }
}