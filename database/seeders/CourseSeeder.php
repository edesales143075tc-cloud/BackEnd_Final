<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code'=>'CS101','name'=>'Introduction to Programming','department'=>'Computing','units'=>3,'instructor'=>'Prof. Santos','slots'=>40],
            ['code'=>'CS102','name'=>'Data Structures & Algorithms','department'=>'Computing','units'=>3,'instructor'=>'Prof. Reyes','slots'=>35],
            ['code'=>'CS201','name'=>'Web Development','department'=>'Computing','units'=>3,'instructor'=>'Prof. Garcia','slots'=>40],
            ['code'=>'CS202','name'=>'Database Management Systems','department'=>'Computing','units'=>3,'instructor'=>'Prof. Dela Cruz','slots'=>35],
            ['code'=>'MA101','name'=>'College Algebra','department'=>'Mathematics','units'=>3,'instructor'=>'Prof. Lim','slots'=>45],
            ['code'=>'MA102','name'=>'Trigonometry','department'=>'Mathematics','units'=>3,'instructor'=>'Prof. Cruz','slots'=>45],
            ['code'=>'MA201','name'=>'Calculus I','department'=>'Mathematics','units'=>4,'instructor'=>'Prof. Torres','slots'=>40],
            ['code'=>'MA202','name'=>'Statistics & Probability','department'=>'Mathematics','units'=>3,'instructor'=>'Prof. Lim','slots'=>45],
            ['code'=>'SC101','name'=>'General Biology','department'=>'Sciences','units'=>3,'instructor'=>'Prof. Mendoza','slots'=>40],
            ['code'=>'SC102','name'=>'General Chemistry','department'=>'Sciences','units'=>3,'instructor'=>'Prof. Flores','slots'=>40],
            ['code'=>'SC201','name'=>'Physics I','department'=>'Sciences','units'=>4,'instructor'=>'Prof. Navarro','slots'=>35],
            ['code'=>'LT101','name'=>'Purposive Communication','department'=>'Literature','units'=>3,'instructor'=>'Prof. Aquino','slots'=>50],
            ['code'=>'LT102','name'=>'Readings in Philippine Lit','department'=>'Literature','units'=>3,'instructor'=>'Prof. Bautista','slots'=>50],
            ['code'=>'LT201','name'=>'Technical Writing','department'=>'Literature','units'=>3,'instructor'=>'Prof. Castillo','slots'=>45],
            ['code'=>'HI101','name'=>'Philippine History','department'=>'History','units'=>3,'instructor'=>'Prof. Ramos','slots'=>50],
            ['code'=>'HI102','name'=>'World History','department'=>'History','units'=>3,'instructor'=>'Prof. Ocampo','slots'=>50],
            ['code'=>'HI201','name'=>'Contemporary World','department'=>'History','units'=>3,'instructor'=>'Prof. Villanueva','slots'=>45],
            ['code'=>'AR101','name'=>'Art Appreciation','department'=>'Arts','units'=>3,'instructor'=>'Prof. Diaz','slots'=>40],
            ['code'=>'AR102','name'=>'Music & Theater Arts','department'=>'Arts','units'=>3,'instructor'=>'Prof. Hernandez','slots'=>40],
            ['code'=>'AR201','name'=>'Digital Arts & Design','department'=>'Arts','units'=>3,'instructor'=>'Prof. Morales','slots'=>35],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->insert(array_merge($course, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}