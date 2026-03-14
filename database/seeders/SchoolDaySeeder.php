<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        $totalStudents = DB::table('students')->count();
        if ($totalStudents === 0) $totalStudents = 520;

        $holidays = [
            '2024-08-26'=>['holiday','National Heroes Day'],
            '2024-11-01'=>['holiday',"All Saints' Day"],
            '2024-11-02'=>['holiday',"All Souls' Day"],
            '2024-11-30'=>['holiday','Bonifacio Day'],
            '2024-12-25'=>['holiday','Christmas Day'],
            '2024-12-30'=>['holiday','Rizal Day'],
            '2025-01-01'=>['holiday',"New Year's Day"],
            '2025-02-14'=>['event',"Valentine's Day Program"],
            '2025-03-28'=>['holiday','Maundy Thursday'],
            '2025-03-29'=>['holiday','Good Friday'],
        ];

        $start   = Carbon::create(2024, 8, 1);
        $end     = Carbon::create(2025, 3, 31);
        $current = $start->copy();

        while ($current->lte($end)) {
            $dateStr = $current->toDateString();

            if ($current->isWeekend()) {
                $current->addDay();
                continue;
            }

            if (isset($holidays[$dateStr])) {
                [$type, $label] = $holidays[$dateStr];
                DB::table('school_days')->insert([
                    'date'=>$dateStr,'type'=>$type,'label'=>$label,
                    'students_present'=>0,'students_absent'=>0,'attendance_rate'=>0,
                    'created_at'=>now(),'updated_at'=>now(),
                ]);
                $current->addDay();
                continue;
            }

            $rate    = min(100, max(80, rand(88, 97) + rand(-3, 3)));
            $present = (int) round($totalStudents * $rate / 100);
            $absent  = $totalStudents - $present;

            DB::table('school_days')->insert([
                'date'=>$dateStr,'type'=>'class','label'=>null,
                'students_present'=>$present,'students_absent'=>$absent,
                'attendance_rate'=>round($rate, 2),
                'created_at'=>now(),'updated_at'=>now(),
            ]);

            $current->addDay();
        }
    }
}