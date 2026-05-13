<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Usman Abbas',
            'marks' => 92,
            'attendance' => 90,
            'course' => 'Laravel'
        ]);

        Student::create([
            'name' => 'Ali Khan',
            'marks' => 75,
            'attendance' => 80,
            'course' => 'PHP'
        ]);

        Student::create([
            'name' => 'Ahmed Raza',
            'marks' => 45,
            'attendance' => 60,
            'course' => 'JavaScript'
        ]);

        Student::create([
            'name' => 'Hamza',
            'marks' => 66,
            'attendance' => 70,
            'course' => 'React'
        ]);
    }
}