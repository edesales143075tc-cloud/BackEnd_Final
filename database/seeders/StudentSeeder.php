<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $firstNamesMale = ['Juan','Jose','Miguel','Carlo','Marco','Andrei','Luis','Mark','John','Patrick','Kevin','Ryan','Christian','James','Daniel','Michael','Gabriel','Rafael','Anton','Paolo'];
        $firstNamesFemale = ['Maria','Ana','Sofia','Isabel','Andrea','Camille','Jasmine','Patricia','Lovely','Angelica','Kristine','Rhea','Sheila','Tricia','Vanessa','Wendy','Yna','Zara','Alyssa','Bianca'];
        $lastNames = ['Santos','Reyes','Cruz','Garcia','Torres','Flores','Mendoza','Lim','Bautista','Aquino','Dela Cruz','Ramos','Ocampo','Diaz','Villanueva','Morales','Hernandez','Castillo','Navarro','Rivera'];
        $addresses = [
            'Barangay Poblacion, General Santos City',
            'Barangay Apopong, General Santos City',
            'Barangay Lagao, General Santos City',
            'Koronadal City, South Cotabato',
            'Surallah, South Cotabato',
            'Polomolok, South Cotabato',
            'Tupi, South Cotabato',
            'Tampakan, South Cotabato',
        ];
        $yearLevels = ['1st','2nd','3rd','4th'];
        $courseIds  = DB::table('courses')->pluck('id')->toArray();

        $monthlyDist = [
            '2024-08'=>52,'2024-09'=>61,'2024-10'=>65,
            '2024-11'=>63,'2024-12'=>58,'2025-01'=>68,
            '2025-02'=>73,'2025-03'=>80,
        ];

        $counter = 1;
        foreach ($monthlyDist as $yearMonth => $count) {
            [$year, $month] = explode('-', $yearMonth);
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);

            for ($i = 0; $i < $count; $i++) {
                $isFemale  = rand(0, 1);
                $firstName = $isFemale ? $firstNamesFemale[array_rand($firstNamesFemale)] : $firstNamesMale[array_rand($firstNamesMale)];
                $lastName  = $lastNames[array_rand($lastNames)];
                $day       = rand(1, $daysInMonth);
                $enrolledAt = sprintf('%s-%02d-%02d', $year, $month, $day);
                $birthYear  = (int)$year - rand(16, 25);
                $birthdate  = sprintf('%d-%02d-%02d', $birthYear, rand(1,12), rand(1,28));
                $studentId  = sprintf('2024-%05d', $counter);
                $email      = strtolower(preg_replace('/\s+/','.',$firstName)).'.'.strtolower(preg_replace('/\s+/','',$lastName)).$counter.'@student.edu';

                DB::table('students')->insert([
                    'student_id'  => $studentId,
                    'first_name'  => $firstName,
                    'last_name'   => $lastName,
                    'email'       => $email,
                    'gender'      => $isFemale ? 'Female' : 'Male',
                    'birthdate'   => $birthdate,
                    'address'     => $addresses[array_rand($addresses)],
                    'course_id'   => $courseIds[array_rand($courseIds)],
                    'year_level'  => $yearLevels[array_rand($yearLevels)],
                    'status'      => 'active',
                    'enrolled_at' => $enrolledAt,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                $counter++;
            }
        }
    }
}