<?php

namespace App\Http\Controllers;

use App\Models\SchoolDay;
use App\Models\Student;
use App\Models\Course;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalStudents  = Student::where('status', 'active')->count();
        $totalCourses   = Course::count();
        $avgAttendance  = SchoolDay::where('type', 'class')->avg('attendance_rate');
        $upcomingEvents = SchoolDay::whereIn('type', ['holiday', 'event'])
            ->where('date', '>=', now()->toDateString())
            ->count();

       $monthlyEnrollment = Student::selectRaw(
    "DATE_FORMAT(enrolled_at, '%b') as month, DATE_FORMAT(enrolled_at, '%Y-%m') as ym, COUNT(*) as enrolled"
)
->groupByRaw("DATE_FORMAT(enrolled_at, '%Y-%m'), DATE_FORMAT(enrolled_at, '%b')")
->orderByRaw("MIN(enrolled_at)")
->get();

        $courseDistribution = Course::withCount(['students as enrolled' => fn($q) =>
            $q->where('status', 'active')
        ])
        ->get()
        ->groupBy('department')
        ->map(fn($courses, $dept) => [
            'name'     => $dept,
            'students' => $courses->sum('enrolled'),
        ])
        ->values();

        $weeklyAttendance = SchoolDay::where('type', 'class')
            ->orderBy('date', 'desc')
            ->take(56)
            ->get()
            ->groupBy(fn($d) => 'W' . $d->date->weekOfYear)
            ->map(fn($days, $week) => [
                'week'    => $week,
                'present' => round($days->avg('attendance_rate')),
                'absent'  => round(100 - $days->avg('attendance_rate')),
            ])
            ->values()
            ->reverse()
            ->values();

        return response()->json([
            'stats' => [
                'total_students'  => $totalStudents,
                'total_courses'   => $totalCourses,
                'avg_attendance'  => round($avgAttendance, 1) . '%',
                'upcoming_events' => $upcomingEvents,
            ],
            'monthly_enrollment'  => $monthlyEnrollment,
            'course_distribution' => $courseDistribution,
            'weekly_attendance'   => $weeklyAttendance,
        ]);
    }

    public function attendance()
    {
        $data = SchoolDay::where('type', 'class')
            ->orderBy('date')
            ->get(['date', 'students_present', 'students_absent', 'attendance_rate']);

        return response()->json($data);
    }
}