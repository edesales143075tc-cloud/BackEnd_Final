<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('course')
            ->when($request->search, fn($q) =>
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name',  'like', "%{$request->search}%")
                  ->orWhere('student_id', 'like', "%{$request->search}%")
            )
            ->orderBy('last_name')
            ->paginate(20);

        return response()->json($students);
    }

    public function monthlyEnrollment()
    {
        $data = Student::selectRaw("DATE_FORMAT(enrolled_at, '%b') as month, COUNT(*) as enrolled")
            ->groupByRaw("DATE_FORMAT(enrolled_at, '%Y-%m')")
            ->orderByRaw("MIN(enrolled_at)")
            ->get();

        return response()->json($data);
    }

    public function stats()
    {
        return response()->json([
            'total'  => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'male'   => Student::where('gender', 'Male')->count(),
            'female' => Student::where('gender', 'Female')->count(),
        ]);
    }
}