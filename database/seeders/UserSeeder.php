<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // إنشاء مستخدم مسؤول (Admin)
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'type' => 'admin',
        ]);

        // إنشاء مستخدم محاضر (Instructor)
        User::create([
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'password' => Hash::make('password'),
            'type' => 'instructor',
            'title' => 'Professor',
            'department' => 'Computer Science',
            'bio' => 'Experienced instructor specializing in web development.',
        ]);

        // إنشاء مستخدم طالب (Student)
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'type' => 'student',
            'academic_year' => 'Third Year',
            'specialization' => 'Software Engineering',
        ]);
    }
}
